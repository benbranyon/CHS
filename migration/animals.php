<?php
/**
 * Migrates animals from the old site's posts to the Dog and Cat post types.
 *
 * Reads a separate copy of the old site's database and writes to this site.
 * Safe to run again with a newer copy: it adds new animals, updates changed
 * ones, and leaves alone any animal edited on this site since the last import.
 *
 * See migration/README.md for how to run it.
 */

namespace CalaverasHumaneMigration;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

class Animals_Command {

	const STATUS_BY_CATEGORY = array(
		'recent-animal-adoption' => 'adopted',
		'available-dogs'         => 'available',
		'available-cats'         => 'available',
		'chs-cat'                => 'available',
		'courtesy-cat'           => 'available',
	);

	const SPECIES = array(
		'dog'               => 'dog',
		'puppies'           => 'dog',
		'litter of puppies' => 'dog',
		'cat'               => 'cat',
		'kittens'           => 'cat',
		'litter of kittens' => 'cat',
	);

	const SEX = array(
		'male'                               => 'male',
		'males'                              => 'male',
		'neutered male'                      => 'male',
		'neutered males'                     => 'male',
		'female'                             => 'female',
		'females'                            => 'female',
		'spayed female'                      => 'female',
		'spayed females'                     => 'female',
		'males and females'                  => 'mixed',
		'spayed females and neutered males'  => 'mixed',
	);

	const AGE = array(
		'kitten'       => 'baby',
		'kittens'      => 'baby',
		'puppy'        => 'baby',
		'puppies'      => 'baby',
		'junior adult' => 'young',
		'young adult'  => 'young',
		'adult'        => 'adult',
		'senior adult' => 'senior',
	);

	const COAT = array(
		'short hair'    => 'short',
		'medium length' => 'medium',
		'long hair'     => 'long',
	);

	// Old wording => new wording. Anything else is kept as a custom value.
	const CONSIDERATIONS = array(
		'Consider adopting a pair!'            => 'Consider adopting a pair',
		'Enjoys the company of other kitties!' => 'Enjoys the company of other cats',
		'Would love a dog friend in new home'  => 'Would love a dog friend',
		'Adoption fee sponsored!'              => 'Adoption fee sponsored',
		'Will be happiest if only pet'         => 'Best as the only pet',
		'Best with no kids'                    => 'Best with no small children',
		'Special Needs'                        => 'Special needs',
	);

	private $old;
	private $run       = false;
	private $refresh   = false;
	private $overrides = array();
	private $files     = array();
	private $notes     = array();
	private $rows      = array();

	/**
	 * Migrate animals. Reports only, unless --run is given.
	 *
	 * ## OPTIONS
	 *
	 * [--run]
	 * : Write the changes. Without this, nothing is changed.
	 *
	 * [--refresh]
	 * : Also rebuild animals whose old post hasn't changed. Use after changing this script.
	 *
	 * [--ids=<ids>]
	 * : Only these old post IDs, comma separated.
	 *
	 * [--source-db=<name>]
	 * : Database holding the copy of the old site.
	 * ---
	 * default: legacy
	 * ---
	 *
	 * [--report=<path>]
	 * : Write a CSV of every animal and what happened to it.
	 */
	public function __invoke( $args, $assoc ) {
		$this->run       = ! empty( $assoc['run'] );
		$this->refresh   = ! empty( $assoc['refresh'] );
		$this->overrides = require __DIR__ . '/overrides.php';

		foreach ( array( 'dog', 'cat' ) as $type ) {
			if ( ! post_type_exists( $type ) ) {
				\WP_CLI::error( "The $type post type isn't registered. Is the site plugin loaded?" );
			}
		}
		if ( ! function_exists( 'acf_get_field' ) || ! acf_get_field( 'field_chs_animal_sex' ) ) {
			\WP_CLI::error( 'The Animal Details fields are missing. Is ACF active?' );
		}

		$source = $assoc['source-db'] ?? 'legacy';
		if ( DB_NAME === $source ) {
			\WP_CLI::error( "--source-db must be a separate copy of the old site, not this site's own database." );
		}
		$this->old = new \wpdb( DB_USER, DB_PASSWORD, $source, DB_HOST );
		$this->old->set_prefix( 'wp_' );
		if ( ! $this->old->get_var( 'SELECT COUNT(*) FROM wp_posts' ) ) {
			\WP_CLI::error( "Can't read posts from the '$source' database." );
		}

		global $wpdb;
		// Match photos by file, not ID: IDs on the two sites drift apart over time.
		$this->files = array_column(
			$wpdb->get_results( "SELECT meta_value, post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file'", ARRAY_A ),
			'post_id',
			'meta_value'
		);

		$posts = $this->old_posts();
		if ( ! empty( $assoc['ids'] ) ) {
			$ids   = array_map( 'intval', explode( ',', $assoc['ids'] ) );
			$posts = array_filter( $posts, fn( $p ) => in_array( (int) $p->ID, $ids, true ) );
		}

		foreach ( $posts as $post ) {
			$this->process( $post );
		}
		if ( empty( $assoc['ids'] ) ) {
			$this->check_removed( wp_list_pluck( $posts, 'ID' ) );
		}

		$this->print_report();
		if ( ! empty( $assoc['report'] ) ) {
			$this->write_csv( $assoc['report'] );
		}
	}

	/**
	 * Published old posts that are animals, by category, plus uncategorized
	 * posts with an animal type.
	 */
	private function old_posts() {
		$slugs = "'" . implode( "','", array_keys( self::STATUS_BY_CATEGORY ) ) . "'";
		return $this->old->get_results(
			"SELECT p.*, GROUP_CONCAT(t.slug) AS categories
			FROM wp_posts p
			JOIN wp_term_relationships r ON r.object_id = p.ID
			JOIN wp_term_taxonomy tt ON tt.term_taxonomy_id = r.term_taxonomy_id AND tt.taxonomy = 'category'
			JOIN wp_terms t ON t.term_id = tt.term_id
			WHERE p.post_type = 'post' AND p.post_status = 'publish'
			GROUP BY p.ID
			HAVING SUM(t.slug IN ($slugs)) > 0
				OR (SUM(t.slug = 'uncategorized') > 0 AND (SELECT COUNT(*) FROM wp_postmeta m WHERE m.post_id = p.ID AND m.meta_key = 'typeanimal' AND m.meta_value <> '') > 0)
			ORDER BY p.post_date"
		);
	}

	private function process( $post ) {
		$meta     = $this->old_meta( $post->ID );
		$override = $this->overrides[ $post->ID ] ?? array();
		$label    = "{$post->post_title} (old post {$post->ID})";

		if ( isset( $override['skip'] ) ) {
			$this->row( $post, 'skipped', '', '', $override['skip'] );
			return;
		}

		$species = $override['species'] ?? self::SPECIES[ $this->norm( $meta['typeanimal'] ?? '' ) ] ?? null;
		if ( ! $species ) {
			$this->row( $post, 'needs a decision', '', '', 'species: ' . ( ( $meta['typeanimal'] ?? '' ) ?: 'not set' ) );
			return;
		}

		$status = $override['status'] ?? null;
		if ( ! $status ) {
			$found = array_intersect_key( self::STATUS_BY_CATEGORY, array_flip( explode( ',', $post->categories ) ) );
			// If a post is in both, the adoption is the newer news.
			$status = in_array( 'adopted', $found, true ) ? 'adopted' : ( reset( $found ) ?: null );
			if ( 'available' === $status && preg_match( '/\b(just|been|was|is|now) adopted\b/i', wp_strip_all_tags( $post->post_content ) ) ) {
				$this->notes['Listed as available, but the text says adopted'][] = $label;
			}
		}
		if ( ! $status ) {
			$this->row( $post, 'needs a decision', $species, '', 'status: no animal category' );
			return;
		}

		$photos = array();
		foreach ( array( '_thumbnail_id', 'second_image', 'third_image' ) as $key ) {
			$photos[ $key ] = $this->photo( (int) ( $meta[ $key ] ?? 0 ), $post->ID, $label );
		}
		if ( ! $photos['_thumbnail_id'] ) {
			$this->notes['No main photo'][] = $label;
		}

		$fields = $this->fields( $meta, $label );

		$source_hash = md5(
			wp_json_encode(
				array( $post->post_title, $post->post_name, $post->post_content, $post->post_excerpt, $post->post_date, $species, $status, $fields, array_column( array_filter( $photos ), 'file' ) )
			)
		);

		$existing = $this->existing( $post->ID );
		if ( $existing ) {
			if ( 'trash' === $existing->post_status ) {
				$this->row( $post, 'skipped', $species, $status, 'in the trash on the new site', $existing->ID );
				return;
			}
			$same   = get_post_meta( $existing->ID, '_chs_source_hash', true ) === $source_hash;
			$edited = get_post_meta( $existing->ID, '_chs_saved_hash', true ) !== $this->saved_hash( $existing->ID );
			if ( $same && ( ! $this->refresh || $edited ) ) {
				$this->row( $post, 'unchanged', $species, $status, $edited ? 'edited on the new site' : '', $existing->ID );
				return;
			}
			if ( $edited ) {
				$this->row( $post, 'conflict', $species, $status, 'changed on both sites, left alone', $existing->ID );
				return;
			}
		}

		$action = $existing ? 'updated' : 'created';
		$id     = $existing ? $existing->ID : 0;
		if ( $this->run ) {
			$id = $this->save( $id, $post, $species, $status, $fields, $photos, $source_hash );
			if ( ! $id ) {
				return;
			}
		}
		$this->row( $post, $action, $species, $status, '', $id );
	}

	private function save( $id, $post, $species, $status, $fields, $photos, $source_hash ) {
		$gallery = array();
		$thumb   = $this->attachment_id( $photos['_thumbnail_id'] );
		foreach ( array( 'second_image', 'third_image' ) as $key ) {
			$photo_id = $this->attachment_id( $photos[ $key ] );
			if ( $photo_id && $photo_id !== $thumb ) {
				$gallery[ $photo_id ] = $photo_id;
			}
		}

		$content = trim( $this->to_blocks( $post->post_content ) . "\n\n" . $this->gallery( $gallery, $post->post_title ) );

		$data = array(
			'ID'            => $id,
			'post_type'     => $species,
			'post_status'   => 'publish',
			'post_title'    => trim( $post->post_title ),
			'post_name'     => $post->post_name,
			'post_content'  => $content,
			'post_excerpt'  => $post->post_excerpt,
			'post_date'     => $post->post_date,
			'post_date_gmt' => $post->post_date_gmt,
			'post_author'   => get_userdata( $post->post_author ) ? $post->post_author : 0,
		);
		$id = wp_insert_post( wp_slash( $data ), true );
		if ( is_wp_error( $id ) ) {
			$this->row( $post, 'failed', $species, $status, $id->get_error_message() );
			return 0;
		}

		wp_set_object_terms( $id, $status, 'animal_status' );
		foreach ( $fields as $name => $value ) {
			update_field( "field_chs_animal_$name", $value, $id );
		}
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		} else {
			delete_post_thumbnail( $id );
		}

		update_post_meta( $id, '_chs_old_post_id', $post->ID );
		update_post_meta( $id, '_chs_source_hash', $source_hash );
		clean_post_cache( $id );
		update_post_meta( $id, '_chs_saved_hash', $this->saved_hash( $id ) );
		return $id;
	}

	/**
	 * Fingerprint of an animal on this site, to notice later edits.
	 */
	private function saved_hash( $id ) {
		$post = get_post( $id );
		$data = array( $post->post_type, $post->post_status, $post->post_title, $post->post_name, $post->post_content, $post->post_excerpt, $post->post_date );

		$terms = wp_get_object_terms( $id, 'animal_status', array( 'fields' => 'slugs' ) );
		sort( $terms );
		$data[] = $terms;
		$data[] = (string) get_post_meta( $id, '_thumbnail_id', true );
		foreach ( acf_get_fields( 'group_chs_animal_details' ) as $field ) {
			// Blank and unset are the same thing, whichever one ACF saved.
			$data[ $field['name'] ] = get_post_meta( $id, $field['name'], true ) ?: '';
		}
		return md5( wp_json_encode( $data ) );
	}

	private function fields( $meta, $label ) {
		$considerations = array();
		foreach ( (array) maybe_unserialize( $meta['personality_traits'] ?? '' ) as $value ) {
			$value = trim( (string) $value );
			if ( '' !== $value && 'None' !== $value ) {
				$considerations[] = self::CONSIDERATIONS[ $value ] ?? $value;
			}
		}

		$location = $this->norm( $meta['location'] ?? '' );
		return array(
			'sex'                    => $this->map( self::SEX, $meta['gender'] ?? '', 'sex', $label ),
			'age_group'              => $this->map( self::AGE, $meta['age'] ?? '', 'age', $label ),
			'birth_date'             => trim( $meta['date_of_birth'] ?? '' ),
			'breed'                  => trim( $meta['breed'] ?? '' ),
			'coat'                   => $this->map( self::COAT, $meta['coat'] ?? '', 'coat', $label ),
			'color'                  => trim( $meta['color'] ?? '' ),
			'special_considerations' => $considerations,
			'in_foster'              => str_contains( $location, 'foster home' ) ? 1 : 0,
		);
	}

	private function map( $map, $value, $name, $label ) {
		$key = $this->norm( $value );
		if ( '' === $key || 'unknown' === $key ) {
			return '';
		}
		if ( ! isset( $map[ $key ] ) ) {
			$this->notes[ "Unrecognized $name, left blank" ][] = "$label: $value";
			return '';
		}
		return $map[ $key ];
	}

	private function norm( $value ) {
		return strtolower( trim( (string) $value ) );
	}

	private function old_meta( $id ) {
		$rows = $this->old->get_results( $this->old->prepare( 'SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id = %d ORDER BY meta_id', $id ) );
		return array_column( $rows, 'meta_value', 'meta_key' );
	}

	private function existing( $old_id ) {
		$found = get_posts(
			array(
				'post_type'   => array( 'dog', 'cat' ),
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'meta_key'    => '_chs_old_post_id',
				'meta_value'  => $old_id,
				'numberposts' => 1,
			)
		);
		return $found[0] ?? null;
	}

	/**
	 * Look up a photo on the old site and find its file here.
	 */
	private function photo( $old_id, $post_id, $label ) {
		if ( ! $old_id ) {
			return null;
		}
		$meta = $this->old_meta( $old_id );
		$file = $meta['_wp_attached_file'] ?? '';
		if ( ! $file ) {
			$this->notes['Photo was deleted from the old media library, skipped'][] = $label;
			return null;
		}
		if ( ! isset( $this->files[ $file ] ) ) {
			if ( ! file_exists( wp_get_upload_dir()['basedir'] . '/' . $file ) ) {
				$this->notes['Photo file missing: copy newer uploads from the live site, then run again'][] = "$label: $file";
				return null;
			}
			$this->notes['Photo to add to the media library'][ $file ] = "$label: $file";
		}
		return array(
			'old_id' => $old_id,
			'file'   => $file,
			'meta'   => $meta,
		);
	}

	/**
	 * This site's attachment ID for a photo, adding it to the media library if needed.
	 */
	private function attachment_id( $photo ) {
		if ( ! $photo ) {
			return 0;
		}
		if ( isset( $this->files[ $photo['file'] ] ) ) {
			return (int) $this->files[ $photo['file'] ];
		}
		$old = $this->old->get_row( $this->old->prepare( 'SELECT * FROM wp_posts WHERE ID = %d', $photo['old_id'] ) );
		$id  = wp_insert_attachment(
			wp_slash(
				array(
					'post_title'     => $old->post_title,
					'post_name'      => $old->post_name,
					'post_excerpt'   => $old->post_excerpt,
					'post_content'   => $old->post_content,
					'post_mime_type' => $old->post_mime_type,
					'post_date'      => $old->post_date,
				)
			),
			$photo['file']
		);
		if ( ! $id ) {
			return 0;
		}
		if ( ! empty( $photo['meta']['_wp_attachment_metadata'] ) ) {
			wp_update_attachment_metadata( $id, maybe_unserialize( $photo['meta']['_wp_attachment_metadata'] ) );
		}
		if ( ! empty( $photo['meta']['_wp_attachment_image_alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $photo['meta']['_wp_attachment_image_alt'] ) );
		}
		$this->files[ $photo['file'] ] = $id;
		return $id;
	}

	private function gallery( $ids, $name ) {
		if ( ! $ids ) {
			return '';
		}
		$images = array();
		foreach ( $ids as $id ) {
			$alt      = get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: trim( $name );
			$images[] = sprintf(
				"<!-- wp:image {\"id\":%1\$d,\"sizeSlug\":\"large\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"%2\$s\" alt=\"%3\$s\" class=\"wp-image-%1\$d\"/></figure>\n<!-- /wp:image -->",
				$id,
				esc_url( wp_get_attachment_image_url( $id, 'large' ) ),
				esc_attr( $alt )
			);
		}
		return "<!-- wp:gallery {\"linkTo\":\"none\"} -->\n<figure class=\"wp-block-gallery has-nested-images columns-default is-cropped\">" . implode( "\n\n", $images ) . "</figure>\n<!-- /wp:gallery -->";
	}

	/**
	 * Turn a Classic Editor description into Paragraph and List blocks.
	 * Drops the inline styles and wrappers left over from pasted text.
	 */
	private function to_blocks( $html ) {
		$html = preg_replace( '#https?://(www\.)?calaverashumane\.org#i', home_url(), $html );
		$html = str_replace( array( "\r\n", "\r", '&nbsp;', "\xC2\xA0" ), array( "\n", "\n", ' ', ' ' ), $html );
		$html = preg_replace( '#</?div[^>]*>#i', "\n\n", $html );
		$html = wp_kses(
			$html,
			array(
				'a'      => array( 'href' => true ),
				'strong' => array(),
				'b'      => array(),
				'em'     => array(),
				'i'      => array(),
				'br'     => array(),
				'p'      => array(),
				'ul'     => array(),
				'ol'     => array(),
				'li'     => array(),
			)
		);
		$html = trim( wpautop( trim( $html ) ) );
		if ( '' === $html ) {
			return '';
		}

		$blocks = array();
		foreach ( preg_split( '#(<(ul|ol)>.*?</\2>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE ) as $i => $part ) {
			if ( 2 === $i % 3 ) {
				continue; // The captured tag name.
			}
			if ( 1 === $i % 3 ) {
				preg_match_all( '#<li>(.*?)</li>#is', $part, $items );
				$list = '';
				foreach ( $items[1] as $item ) {
					$item = trim( preg_replace( '#</?p>#', '', $item ) );
					if ( '' !== $item ) {
						$list .= "<!-- wp:list-item -->\n<li>$item</li>\n<!-- /wp:list-item -->\n\n";
					}
				}
				$list = trim( $list );
				if ( '' !== $list ) {
					$ordered  = 0 === stripos( $part, '<ol' );
					$tag      = $ordered ? 'ol' : 'ul';
					$blocks[] = '<!-- wp:list ' . ( $ordered ? '{"ordered":true} ' : '' ) . "-->\n<$tag class=\"wp-block-list\">$list</$tag>\n<!-- /wp:list -->";
				}
				continue;
			}
			foreach ( preg_split( '#</?p>#i', $part ) as $text ) {
				$text = trim( preg_replace( '#^(\s*<br ?/?>)+|(<br ?/?>\s*)+$#i', '', trim( $text ) ) );
				$text = preg_replace( '#<br ?/?>\s*#i', '<br>', $text );
				if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
					continue;
				}
				$blocks[] = "<!-- wp:paragraph -->\n<p>" . force_balance_tags( $text ) . "</p>\n<!-- /wp:paragraph -->";
			}
		}
		return implode( "\n\n", $blocks );
	}

	/**
	 * Report animals imported earlier that are no longer published on the old site.
	 */
	private function check_removed( $current_ids ) {
		$imported = get_posts(
			array(
				'post_type'   => array( 'dog', 'cat' ),
				'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
				'meta_key'    => '_chs_old_post_id',
				'numberposts' => -1,
			)
		);
		foreach ( $imported as $post ) {
			$old_id = get_post_meta( $post->ID, '_chs_old_post_id', true );
			if ( ! in_array( (string) $old_id, array_map( 'strval', $current_ids ), true ) ) {
				$this->notes['No longer on the old site, left as is here'][] = "{$post->post_title} (old post $old_id)";
			}
		}
	}

	private function row( $post, $action, $species, $status, $note = '', $id = 0 ) {
		$this->rows[] = array(
			'old_id'  => $post->ID,
			'name'    => trim( $post->post_title ),
			'posted'  => substr( $post->post_date, 0, 10 ),
			'action'  => $action,
			'type'    => $species,
			'status'  => $status,
			'note'    => $note,
			'old_url' => "/{$post->post_name}/",
			'new_url' => $species ? "/{$species}s/{$post->post_name}/" : '',
			'new_id'  => $id ?: '',
		);
	}

	private function print_report() {
		\WP_CLI::log( $this->run ? 'Migration finished.' : 'DRY RUN: nothing was changed. Add --run to write the changes.' );
		\WP_CLI::log( '' );

		$counts = array();
		foreach ( $this->rows as $row ) {
			$key            = trim( "{$row['action']}: {$row['type']} {$row['status']}", ': ' );
			$counts[ $key ] = ( $counts[ $key ] ?? 0 ) + 1;
		}
		ksort( $counts );
		foreach ( $counts as $key => $count ) {
			\WP_CLI::log( sprintf( '%5d  %s', $count, $key ) );
		}

		foreach ( array( 'needs a decision', 'conflict', 'failed', 'skipped' ) as $action ) {
			$rows = array_filter( $this->rows, fn( $r ) => $action === $r['action'] );
			if ( $rows ) {
				\WP_CLI::log( "\n" . ucfirst( $action ) . ':' );
				foreach ( $rows as $row ) {
					\WP_CLI::log( "  - {$row['name']} (old post {$row['old_id']}): {$row['note']}" );
				}
			}
		}
		foreach ( $this->notes as $title => $items ) {
			$items = array_unique( $items );
			\WP_CLI::log( "\n$title (" . count( $items ) . '):' );
			foreach ( $items as $item ) {
				\WP_CLI::log( "  - $item" );
			}
		}
	}

	private function write_csv( $path ) {
		$file = fopen( $path, 'w' );
		if ( ! $file ) {
			\WP_CLI::error( "Can't write $path." );
		}
		if ( $this->rows ) {
			fputcsv( $file, array_keys( $this->rows[0] ), ',', '"', '' );
			foreach ( $this->rows as $row ) {
				fputcsv( $file, $row, ',', '"', '' );
			}
		}
		fclose( $file );
		\WP_CLI::log( "\nReport: $path" );
	}
}

\WP_CLI::add_command( 'chs migrate-animals', __NAMESPACE__ . '\Animals_Command' );
