<?php
/**
 * Converts news posts to blocks, keeping their addresses, dates and photos.
 *
 * Reads a separate copy of the old site's database. Posts already on this site
 * are updated in place and newer ones are added. Posts edited on this site
 * since the last run are left alone.
 *
 * See migration/README.md for how to run it.
 */

namespace CalaverasHumaneMigration;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once __DIR__ . '/old-site.php';

class News_Command {

	use Old_Site;

	// Facebook videos that were added in Elementor, outside the post's text.
	const FACEBOOK_VIDEOS = array(
		49524 => 'https://www.facebook.com/CalaverasHumaneSociety/videos/792096121739308/',
		51214 => 'https://www.facebook.com/CalaverasHumaneSociety/videos/792096121739308/',
	);

	private $run     = false;
	private $refresh = false;
	private $rows    = array();
	private $label   = '';
	private $animals = array(); // Slug => new address.
	private $moved   = array(); // Old path => new path.

	/**
	 * Convert news posts to blocks. Reports only, unless --run is given.
	 *
	 * ## OPTIONS
	 *
	 * [--run]
	 * : Write the changes. Without this, nothing is changed.
	 *
	 * [--refresh]
	 * : Also rebuild posts that haven't changed on the old site. Use after changing this script.
	 *
	 * [--ids=<ids>]
	 * : Only these old post IDs, comma separated.
	 *
	 * [--source-db=<name>]
	 * : Database holding the copy of the old site.
	 * ---
	 * default: legacy
	 * ---
	 */
	public function __invoke( $args, $assoc ) {
		$this->run     = ! empty( $assoc['run'] );
		$this->refresh = ! empty( $assoc['refresh'] );
		$this->connect( $assoc['source-db'] ?? 'legacy' );

		foreach ( get_posts( array( 'post_type' => array( 'dog', 'cat' ), 'numberposts' => -1 ) ) as $animal ) {
			$this->animals[ $animal->post_name ] = get_permalink( $animal );
		}
		foreach ( \CalaverasHumaneSite\REDIRECTS as $new => $old_paths ) {
			$this->moved += array_fill_keys( $old_paths, $new );
		}

		// Save the HTML as converted, without a revision for every post.
		kses_remove_filters();
		add_filter( 'wp_revisions_to_keep', '__return_zero' );

		$ids = array_filter( array_map( 'intval', explode( ',', $assoc['ids'] ?? '' ) ) );
		foreach ( $this->old_posts() as $post ) {
			if ( ! $ids || in_array( (int) $post->ID, $ids, true ) ) {
				$this->process( $post );
			}
		}
		$this->print_report();
	}

	private function old_posts() {
		return $this->old->get_results(
			"SELECT p.* FROM wp_posts p
			JOIN wp_term_relationships r ON r.object_id = p.ID
			JOIN wp_term_taxonomy tt ON tt.term_taxonomy_id = r.term_taxonomy_id AND tt.taxonomy = 'category'
			JOIN wp_terms t ON t.term_id = tt.term_id AND t.slug = 'news-events'
			WHERE p.post_type = 'post' AND p.post_status IN ('publish', 'private', 'draft')
			ORDER BY p.post_date"
		);
	}

	private function process( $post ) {
		$this->label = ( trim( $post->post_title ) ?: '(no title)' ) . " (old post {$post->ID})";
		$meta        = $this->old_meta( $post->ID );
		$existing    = $this->existing( $post );
		if ( ! $existing && 'draft' === $post->post_status ) {
			$this->rows[] = array( 'skipped', 'draft on the old site' );
			return;
		}
		if ( ! trim( $post->post_title ) ) {
			$this->notes['No title'][] = $this->label . " /{$post->post_name}/";
		}

		$photo       = $this->photo( (int) ( $meta['_thumbnail_id'] ?? 0 ), $post->ID, $this->label );
		$button      = array( trim( $meta['link_name'] ?? '' ), trim( $meta['link'] ?? '' ) );
		$video       = (int) ( $meta['self_hosted_video'] ?? 0 );
		$source_hash = md5( wp_json_encode( array( $post->post_title, $post->post_name, $post->post_status, $post->post_content, $post->post_excerpt, $post->post_date, $photo['file'] ?? '', $button, $video ) ) );

		if ( $existing ) {
			$saved  = get_post_meta( $existing->ID, '_chs_saved_hash', true );
			$edited = $saved ? $saved !== $this->saved_hash( $existing->ID ) : $existing->post_modified > $post->post_modified;
			$same   = get_post_meta( $existing->ID, '_chs_source_hash', true ) === $source_hash;
			if ( 'trash' === $existing->post_status ) {
				$this->rows[] = array( 'skipped', 'in the trash on the new site' );
				return;
			}
			if ( $same && ( ! $this->refresh || $edited ) ) {
				$this->rows[] = array( 'unchanged', $edited ? 'edited on the new site' : '' );
				return;
			}
			if ( $edited ) {
				$this->rows[] = array( 'conflict', 'changed on both sites, left alone' );
				return;
			}
		}

		$content = $this->to_blocks( $post->post_content );
		if ( $video ) {
			$content[] = $this->video( $video );
		}
		if ( isset( self::FACEBOOK_VIDEOS[ $post->ID ] ) ) {
			$content[] = $this->button( 'Watch the video on Facebook', self::FACEBOOK_VIDEOS[ $post->ID ] );
		}
		if ( $button[0] && $button[1] ) {
			$content[] = $this->button( esc_html( $button[0] ), $button[1] );
		} elseif ( $button[0] || $button[1] ) {
			$this->notes['Button is missing its text or link, left out'][] = "$this->label: " . implode( '', $button );
		}
		$content = implode( "\n\n", array_filter( $content ) );
		$this->compare_text( $post->post_content, $content );

		if ( $this->run ) {
			$this->save( $existing, $post, $content, $photo, $source_hash );
		}
		$this->rows[] = array( $existing ? 'converted' : 'added', '' );
	}

	private function existing( $post ) {
		$here = get_post( $post->ID );
		if ( $here && 'post' === $here->post_type && $here->post_date === $post->post_date ) {
			return $here;
		}
		$found = get_posts(
			array(
				'post_type'   => 'post',
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'meta_key'    => '_chs_old_post_id',
				'meta_value'  => $post->ID,
				'numberposts' => 1,
			)
		);
		return $found[0] ?? null;
	}

	private function save( $existing, $post, $content, $photo, $source_hash ) {
		global $wpdb;
		$id = wp_insert_post(
			wp_slash(
				array(
					'ID'            => $existing ? $existing->ID : 0,
					'post_type'     => 'post',
					'post_status'   => $post->post_status,
					'post_title'    => trim( $post->post_title ),
					'post_name'     => $post->post_name,
					'post_content'  => $content,
					'post_excerpt'  => $post->post_excerpt,
					'post_date'     => $post->post_date,
					'post_date_gmt' => $post->post_date_gmt,
					'post_author'   => get_userdata( $post->post_author ) ? $post->post_author : 0,
					'page_template' => 'default',
				)
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			\WP_CLI::error( "$this->label: " . $id->get_error_message() );
		}
		// Converting isn't an edit, so keep the old "last modified" date.
		$wpdb->update(
			$wpdb->posts,
			array(
				'post_modified'     => $post->post_modified,
				'post_modified_gmt' => $post->post_modified_gmt,
			),
			array( 'ID' => $id )
		);
		clean_post_cache( $id );

		foreach ( array( 'category', 'post_tag' ) as $taxonomy ) {
			$names = $this->old->get_col( $this->old->prepare( 'SELECT t.name FROM wp_terms t JOIN wp_term_taxonomy tt ON tt.term_id = t.term_id JOIN wp_term_relationships r ON r.term_taxonomy_id = tt.term_taxonomy_id WHERE r.object_id = %d AND tt.taxonomy = %s', $post->ID, $taxonomy ) );
			$terms = array();
			foreach ( $names as $name ) {
				$term = get_term_by( 'name', $name, $taxonomy, ARRAY_A ) ?: wp_insert_term( $name, $taxonomy );
				if ( ! is_wp_error( $term ) ) {
					$terms[] = (int) $term['term_id'];
				}
			}
			wp_set_object_terms( $id, $terms, $taxonomy );
		}

		$thumb = $this->attachment_id( $photo );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		} else {
			delete_post_thumbnail( $id );
		}
		delete_post_meta( $id, '_elementor_edit_mode' );
		delete_post_meta( $id, 'classic-editor-remember' );

		update_post_meta( $id, '_chs_old_post_id', $post->ID );
		update_post_meta( $id, '_chs_source_hash', $source_hash );
		update_post_meta( $id, '_chs_saved_hash', $this->saved_hash( $id ) );
		if ( $post->post_name && get_post( $id )->post_name !== $post->post_name ) {
			$this->notes['ADDRESS CHANGED'][] = "$this->label: /{$post->post_name}/ became /" . get_post( $id )->post_name . '/';
		}
	}

	/**
	 * Fingerprint of a post on this site, to notice later edits.
	 */
	private function saved_hash( $id ) {
		$post = get_post( $id );
		return md5( wp_json_encode( array( $post->post_status, $post->post_title, $post->post_name, $post->post_content, $post->post_excerpt, $post->post_date, (string) get_post_meta( $id, '_thumbnail_id', true ) ) ) );
	}

	/**
	 * Turn Classic Editor HTML into a list of blocks.
	 * Drops the wrappers, classes and inline styles left from pasted text.
	 */
	private function to_blocks( $html ) {
		$html = str_replace( array( "\r\n", "\r", '&nbsp;', "\xC2\xA0" ), array( "\n", "\n", ' ', ' ' ), $html );
		$doc  = new \DOMDocument();
		libxml_use_internal_errors( true );
		$doc->loadHTML( '<?xml encoding="utf-8"?><body>' . wpautop( trim( $html ) ) . '</body>' );
		libxml_clear_errors();
		return $this->walk( $doc->getElementsByTagName( 'body' )->item( 0 ) );
	}

	private function walk( $parent ) {
		$blocks = array();
		$text   = '';
		$this->collect( $parent, $blocks, $text );
		$this->flush( $blocks, $text );
		return $blocks;
	}

	private function collect( $parent, &$blocks, &$text ) {
		foreach ( iterator_to_array( $parent->childNodes ) as $node ) {
			$tag = strtolower( $node->nodeName );
			if ( XML_TEXT_NODE === $node->nodeType ) {
				$text .= $this->inline( $node );
				continue;
			}
			if ( XML_ELEMENT_NODE !== $node->nodeType ) {
				continue;
			}
			if ( 'a' === $tag && 'button' === $node->getAttribute( 'role' ) ) {
				$this->flush( $blocks, $text );
				$blocks[] = $this->button( trim( $this->inline_children( $node ) ), $node->getAttribute( 'href' ) );
			} elseif ( 'img' === $tag && ! $this->is_emoji( $node ) ) {
				$this->flush( $blocks, $text );
				$blocks[] = $this->image( $node );
			} elseif ( preg_match( '/^h[1-6]$/', $tag ) ) {
				$this->flush( $blocks, $text );
				$inner = $this->tidy( $this->inline_children( $node ) );
				$level = max( 2, (int) $tag[1] );
				if ( '' !== $inner ) {
					$blocks[] = '<!-- wp:heading ' . ( 2 === $level ? '' : "{\"level\":$level} " ) . "-->\n<h$level class=\"wp-block-heading\">$inner</h$level>\n<!-- /wp:heading -->";
				}
			} elseif ( 'ul' === $tag || 'ol' === $tag ) {
				$this->flush( $blocks, $text );
				$blocks[] = $this->list_block( $node, $tag );
			} elseif ( 'blockquote' === $tag ) {
				$this->flush( $blocks, $text );
				$blocks[] = "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">" . implode( "\n\n", array_filter( $this->walk( $node ) ) ) . "</blockquote>\n<!-- /wp:quote -->";
			} elseif ( 'hr' === $tag ) {
				$this->flush( $blocks, $text );
				$blocks[] = "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->";
			} elseif ( in_array( $tag, array( 'iframe', 'video', 'script', 'object', 'table' ), true ) ) {
				$this->notes['Has something the script leaves out'][] = "$this->label: <$tag>";
			} elseif ( $this->has_block_inside( $node ) || in_array( $tag, array( 'p', 'div', 'section', 'figure', 'figcaption' ), true ) ) {
				$is_block = ! in_array( $tag, array( 'a', 'span', 'strong', 'b', 'em', 'i', 'u' ), true );
				if ( $is_block ) {
					$this->flush( $blocks, $text );
				}
				if ( 'figcaption' !== $tag ) { // Added with its image.
					$this->collect( $node, $blocks, $text );
				}
				if ( $is_block ) {
					$this->flush( $blocks, $text );
				}
			} else {
				$text .= $this->inline( $node );
			}
		}
	}

	private function has_block_inside( $node ) {
		foreach ( $node->getElementsByTagName( '*' ) as $child ) {
			$tag = strtolower( $child->nodeName );
			if ( 'img' === $tag ? ! $this->is_emoji( $child ) : preg_match( '/^(p|div|h[1-6]|ul|ol|blockquote|figure|hr)$/', $tag ) ) {
				return true;
			}
		}
		return false;
	}

	private function is_emoji( $img ) {
		return str_contains( $img->getAttribute( 'src' ), 'emoji' );
	}

	private function inline_children( $node ) {
		$html = '';
		foreach ( $node->childNodes as $child ) {
			$html .= $this->inline( $child );
		}
		return $html;
	}

	private function inline( $node ) {
		if ( XML_TEXT_NODE === $node->nodeType ) {
			return preg_replace( '/\s+/u', ' ', htmlspecialchars( $node->nodeValue, ENT_NOQUOTES ) );
		}
		if ( XML_ELEMENT_NODE !== $node->nodeType ) {
			return '';
		}
		$tag = strtolower( $node->nodeName );
		if ( 'br' === $tag ) {
			return '<br>';
		}
		if ( 'img' === $tag ) {
			return htmlspecialchars( $node->getAttribute( 'alt' ), ENT_NOQUOTES );
		}
		$inner = $this->inline_children( $node );
		$tag   = array( 'b' => 'strong', 'i' => 'em' )[ $tag ] ?? $tag;
		if ( '' === trim( $inner ) || '<br>' === trim( $inner ) ) {
			return $inner;
		}
		if ( 'a' === $tag && $node->getAttribute( 'href' ) ) {
			return '<a href="' . esc_url( $this->link( $node->getAttribute( 'href' ) ) ) . "\">$inner</a>";
		}
		return in_array( $tag, array( 'strong', 'em', 'sup', 'sub' ), true ) ? "<$tag>$inner</$tag>" : $inner;
	}

	/**
	 * Remove line breaks and spaces from the ends.
	 */
	private function tidy( $html ) {
		$html = preg_replace( '#\s*<br>\s*#', '<br>', $html );
		return trim( preg_replace( '#^(\s|<br>)+|(\s|<br>)+$#', '', $html ) );
	}

	/**
	 * Save collected text as paragraphs. Two line breaks in a row start a new one.
	 */
	private function flush( &$blocks, &$text ) {
		$text  = $this->tidy( $text );
		$parts = preg_split( '#(?:<br>){2,}#', $text );
		foreach ( $parts as $part ) {
			if ( force_balance_tags( $part ) !== $part ) {
				$parts = array( $text ); // Would cut a bold phrase or link in half.
				break;
			}
		}
		foreach ( $parts as $part ) {
			$part  = $this->tidy( $part );
			$plain = trim( wp_strip_all_tags( $part ) );
			if ( '' === $plain ) {
				continue;
			}
			if ( preg_match( '#^https?://(www\.)?(youtu\.be|youtube\.com)/\S+$#', $plain ) ) {
				$blocks[] = '<!-- wp:embed ' . wp_json_encode( array( 'url' => $plain, 'type' => 'video', 'providerNameSlug' => 'youtube', 'responsive' => true, 'className' => 'wp-embed-aspect-16-9 wp-has-aspect-ratio' ), JSON_UNESCAPED_SLASHES ) . " -->\n<figure class=\"wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio\"><div class=\"wp-block-embed__wrapper\">\n$plain\n</div></figure>\n<!-- /wp:embed -->";
				continue;
			}
			$part     = str_replace( '<br>', "<br>\n", $part ); // Keeps words apart in excerpts.
			$blocks[] = "<!-- wp:paragraph -->\n<p>$part</p>\n<!-- /wp:paragraph -->";
		}
		$text = '';
	}

	private function list_block( $node, $tag ) {
		$items = '';
		foreach ( $node->childNodes as $child ) {
			$inner = 'li' === $child->nodeName ? $this->tidy( $this->inline_children( $child ) ) : '';
			if ( '' !== $inner ) {
				$items .= "<!-- wp:list-item -->\n<li>$inner</li>\n<!-- /wp:list-item -->\n\n";
			}
		}
		if ( ! $items ) {
			return '';
		}
		return '<!-- wp:list ' . ( 'ol' === $tag ? '{"ordered":true} ' : '' ) . "-->\n<$tag class=\"wp-block-list\">" . trim( $items ) . "</$tag>\n<!-- /wp:list -->";
	}

	private function button( $text, $url ) {
		if ( '' === $text ) {
			return '';
		}
		return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( $this->link( $url ) ) . "\">$text</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	}

	/**
	 * An uploaded file's attachment ID here, adding it to the media library if needed.
	 */
	private function upload_id( $file ) {
		foreach ( array_unique( array( $file, preg_replace( '/-\d+x\d+(\.\w+)$/', '$1', $file ) ) ) as $try ) {
			if ( isset( $this->files[ $try ] ) ) {
				return (int) $this->files[ $try ];
			}
			$old_id = (int) $this->old->get_var( $this->old->prepare( "SELECT post_id FROM wp_postmeta WHERE meta_key = '_wp_attached_file' AND meta_value = %s", $try ) );
			if ( $old_id ) {
				$photo = $this->photo( $old_id, 0, $this->label );
				return $this->run ? $this->attachment_id( $photo ) : 0;
			}
		}
		return 0;
	}

	private function image( $img ) {
		$src = html_entity_decode( $img->getAttribute( 'src' ) );
		if ( ! preg_match( '#/wp-content/uploads/(.+)$#', strtok( $src, '?' ), $match ) ) {
			$this->notes['Photo is on another website, left out'][] = "$this->label: $src";
			return '';
		}
		$file = rawurldecode( $match[1] );
		if ( ! file_exists( wp_get_upload_dir()['basedir'] . '/' . $file ) ) {
			$this->notes['Photo file missing, left out'][] = "$this->label: $file";
			return '';
		}
		$id      = $this->upload_id( $file );
		$url     = $id ? wp_get_attachment_image_url( $id, 'large' ) : home_url( "/wp-content/uploads/$file" );
		$alt     = $img->getAttribute( 'alt' );
		$caption = '';
		$holder  = $img->parentNode;
		while ( $holder && 'body' !== $holder->nodeName ) {
			if ( 'figure' === $holder->nodeName ) {
				$found   = $holder->getElementsByTagName( 'figcaption' )->item( 0 );
				$caption = $found ? $this->tidy( $this->inline_children( $found ) ) : '';
				break;
			}
			$holder = $holder->parentNode;
		}
		return '<!-- wp:image {' . ( $id ? "\"id\":$id," : '' ) . "\"sizeSlug\":\"large\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"" . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . ( $id ? " class=\"wp-image-$id\"" : '' ) . '/>' . ( $caption ? "<figcaption class=\"wp-element-caption\">$caption</figcaption>" : '' ) . "</figure>\n<!-- /wp:image -->";
	}

	private function video( $old_id ) {
		$file = $this->old_meta( $old_id )['_wp_attached_file'] ?? '';
		$id   = $file ? $this->upload_id( $file ) : 0;
		$url  = $id ? wp_get_attachment_url( $id ) : '';
		if ( ! $url ) {
			$this->notes['Video not found'][] = $this->label;
			return '';
		}
		return "<!-- wp:video {\"id\":$id} -->\n<figure class=\"wp-block-video\"><video controls src=\"" . esc_url( $url ) . "\"></video></figure>\n<!-- /wp:video -->";
	}

	/**
	 * Point links at this site, and straight at pages that have moved.
	 */
	private function link( $url ) {
		$url = trim( html_entity_decode( $url ) );
		$url = preg_replace( '#^ttps?://#', 'https://', $url ); // A typo in one post.
		$url = preg_replace( '#^mailto:(.*)@calaver\d+\.wp\d+\.tmd\.cloud#i', 'mailto:$1@calaverashumane.org', $url );
		if ( preg_match( '#^[\w.+-]+@[\w.-]+$#', $url ) ) {
			$url = "mailto:$url";
		}
		$url = preg_replace( '#^https?://((www\.)?calaverashumane\.org|calaver\d+\.wp\d+\.tmd\.cloud)(?=[/?\#]|$)#i', home_url(), $url );
		if ( ! str_starts_with( $url, home_url() ) || str_contains( $url, '/wp-content/' ) ) {
			return $url;
		}
		$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
		if ( isset( $this->animals[ $path ] ) ) {
			return $this->animals[ $path ];
		}
		for ( $try = $path; '' !== $try && '.' !== $try; $try = dirname( $try ) ) {
			if ( isset( $this->moved[ $try ] ) && ! get_page_by_path( $path, OBJECT, 'post' ) ) {
				return home_url( $this->moved[ $try ] );
			}
		}
		return $url;
	}

	/**
	 * Make sure no words were lost.
	 */
	private function compare_text( $old, $new ) {
		$letters = function ( $html ) {
			$html = preg_replace_callback( '#<img[^>]*emoji[^>]*alt="([^"]*)"[^>]*>#', fn( $m ) => $m[1], $html );
			return preg_replace( '/[^\p{L}\p{N}]+/u', '', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5 ) );
		};
		if ( ! str_starts_with( $letters( $new ), $letters( $old ) ) ) {
			$this->notes['TEXT DIFFERS'][] = $this->label;
		}
	}

	private function print_report() {
		\WP_CLI::log( ( $this->run ? 'Migration finished.' : 'DRY RUN: nothing was changed. Add --run to write the changes.' ) . "\n" );
		$counts = array_count_values( array_map( fn( $row ) => implode( ': ', array_filter( $row ) ), $this->rows ) );
		ksort( $counts );
		foreach ( $counts as $what => $count ) {
			\WP_CLI::log( sprintf( '%5d  %s', $count, $what ) );
		}
		foreach ( $this->notes as $title => $items ) {
			$items = array_unique( $items );
			\WP_CLI::log( "\n$title (" . count( $items ) . "):\n  - " . implode( "\n  - ", $items ) );
		}
	}
}

\WP_CLI::add_command( 'chs migrate-news', __NAMESPACE__ . '\News_Command' );
