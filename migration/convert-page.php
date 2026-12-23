<?php
/**
 * WP-CLI command that drafts a block version of an Elementor page.
 *
 * It writes a file to migration/pages/ and doesn't change the site. Review
 * the file, adjust the layout, then use "chs build-page" to publish it.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneMigration;

/**
 * Converts one page.
 */
class Convert_Page_Command {

	/**
	 * Things to check by hand.
	 *
	 * @var string[]
	 */
	private $notes = array();

	/**
	 * Anchor waiting for the next section.
	 *
	 * @var string
	 */
	private $anchor = '';

	/**
	 * Page heading waiting for the first text on the page.
	 *
	 * @var string
	 */
	private $page_title = '';

	/**
	 * Rows of jump links already used, so repeats can be left out.
	 *
	 * @var bool
	 */
	private $has_jump_links = false;

	/**
	 * Draft a block version of an Elementor page.
	 *
	 * ## OPTIONS
	 *
	 * <page>
	 * : The page's path, such as "where-why" or "services/pets-veterans".
	 *
	 * [--force]
	 * : Replace an existing draft file.
	 */
	public function __invoke( $args, $flags ) {
		$page = get_page_by_path( $args[0] );
		$data = $page ? json_decode( get_post_meta( $page->ID, '_elementor_data', true ), true ) : null;
		if ( ! $data ) {
			\WP_CLI::error( 'No Elementor page at that path.' );
		}
		$file = __DIR__ . '/pages/' . $page->post_name . '.php';
		if ( is_file( $file ) && empty( $flags['force'] ) ) {
			\WP_CLI::error( "$file already exists. Use --force to replace it." );
		}

		$this->page_title = $page->post_title;
		$sections         = array();
		foreach ( $data as $element ) {
			$anchor = $this->anchor;
			$inner  = $this->container( $element, true );
			if ( '' === $inner ) {
				continue;
			}
			// An anchor at the start of a section belongs to that section.
			if ( ! $anchor && $this->anchor && $this->starts_with_anchor( $element ) ) {
				$anchor       = $this->anchor;
				$this->anchor = '';
			} elseif ( $anchor === $this->anchor ) {
				$this->anchor = '';
			}
			$sections[] = $this->section( $inner, $anchor, 1 === count( $sections ) % 2 ? 'tertiary' : '' );
		}
		if ( $this->anchor ) {
			$this->notes[] = "Anchor #{$this->anchor} had nothing after it.";
		}

		$body = $this->portable_urls( implode( "\n\n", $sections ) );
		$head = "<?php\n/**\n * {$page->post_title}\n *\n * Drafted from Elementor by \"chs convert-page {$args[0]}\".\n * Build it with: ddev wp --require=migration/pages.php chs build-page {$args[0]}\n */\n?>\n";
		file_put_contents( $file, $head . $body . "\n" );

		foreach ( array_unique( $this->notes ) as $note ) {
			\WP_CLI::log( "- $note" );
		}
		\WP_CLI::success( "Wrote $file" );
	}

	private function starts_with_anchor( $element ) {
		while ( ! empty( $element['elements'] ) ) {
			$element = $element['elements'][0];
		}
		return 'menu-anchor' === ( $element['widgetType'] ?? '' );
	}

	/**
	 * Convert a section, column or container and everything in it.
	 */
	private function container( $element, $top = false ) {
		$children = $element['elements'] ?? array();
		$columns  = array_filter( $children, fn( $c ) => 'column' === $c['elType'] );

		if ( count( $columns ) > 1 ) {
			$html = array();
			foreach ( $columns as $column ) {
				$inner = $this->container( $column );
				if ( '' !== $inner ) {
					$html[] = $inner;
				}
			}
			if ( count( $html ) < 2 ) {
				return $html[0] ?? '';
			}
			// Center the columns only when one of them is just a photo.
			$photo  = array_filter( $html, fn( $c ) => str_starts_with( $c, '<!-- wp:image' ) && 1 === substr_count( $c, '<!-- /wp:' ) );
			$attr   = $photo ? '"verticalAlignment":"center",' : '';
			$column = $photo ? ' {"verticalAlignment":"center"}' : '';
			$class  = $photo ? ' is-vertically-aligned-center' : '';
			$html   = array_map( fn( $c ) => "<!-- wp:column$column -->\n<div class=\"wp-block-column$class\">$c</div>\n<!-- /wp:column -->", $html );
			return "<!-- wp:columns {" . $attr . "\"align\":\"wide\",\"style\":{\"spacing\":{\"blockGap\":{\"left\":\"var:preset|spacing|x-large\"}}}} -->\n<div class=\"wp-block-columns alignwide" . ( $photo ? ' are-vertically-aligned-center' : '' ) . '">' . implode( "\n\n", $html ) . "</div>\n<!-- /wp:columns -->";
		}

		// A section with one column is just that column.
		if ( $top && 1 === count( $children ) && 1 === count( $columns ) ) {
			return $this->container( $children[0], true );
		}

		$blocks  = array();
		$buttons = array();
		foreach ( $children as $child ) {
			if ( 'button' === ( $child['widgetType'] ?? '' ) ) {
				$buttons[] = $child['settings'];
				continue;
			}
			$blocks[] = $this->buttons( $buttons );
			$buttons  = array();
			$blocks[] = 'widget' === $child['elType'] ? $this->widget( $child ) : $this->container( $child );
		}
		$blocks[] = $this->buttons( $buttons );
		$blocks   = array_filter( $blocks );
		return $top ? $this->align_text( $blocks ) : implode( "\n\n", $blocks );
	}

	/**
	 * Line text up with the left edge of the wide blocks around it.
	 */
	private function align_text( $blocks ) {
		$html = array();
		$text = array();
		$wrap = function () use ( &$html, &$text ) {
			if ( $text ) {
				$html[] = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"constrained\",\"justifyContent\":\"left\"}} -->\n<div class=\"wp-block-group alignwide\">" . implode( "\n\n", $text ) . "</div>\n<!-- /wp:group -->";
				$text   = array();
			}
		};
		foreach ( $blocks as $block ) {
			if ( str_contains( strtok( $block, "\n" ), '"align":"wide"' ) ) {
				$wrap();
				$html[] = $block;
			} else {
				$text[] = $block;
			}
		}
		$wrap();
		return implode( "\n\n", $html );
	}

	/**
	 * Convert a widget.
	 */
	private function widget( $widget ) {
		$s = $widget['settings'] ?? array();
		switch ( $widget['widgetType'] ) {
			case 'heading':
				$text = trim( preg_replace( '/\s+/u', ' ', $s['title'] ?? '' ) );
				return '' === $text ? '' : $this->title() . $this->heading( $this->linked( esc_html( html_entity_decode( $text ) ), $s ) );
			case 'text-editor':
				$html = $this->text( $s['editor'] ?? '' );
				return $html ? $this->title() . $html : '';
			case 'image':
				return $this->image( $s['image'] ?? array(), $s );
			case 'divider':
			case 'spacer':
				return '';
			case 'menu-anchor':
				$this->anchor = $s['anchor'] ?? '';
				return '';
			case 'html':
			case 'shortcode':
				$this->notes[] = 'Has custom HTML or a shortcode. Test it on the page.';
				return "<!-- wp:html -->\n" . trim( str_replace( "\r", '', $s['html'] ?? $s['shortcode'] ?? '' ) ) . "\n<!-- /wp:html -->";
			case 'google_maps':
				$src = 'https://maps.google.com/maps?q=' . rawurlencode( $s['address'] ?? '' ) . '&amp;z=' . (int) ( $s['zoom']['size'] ?? 12 ) . '&amp;output=embed';
				return "<!-- wp:html -->\n<iframe src=\"$src\" title=\"Map of " . esc_attr( $s['address'] ?? '' ) . "\" width=\"100%\" height=\"400\" style=\"border:0;border-radius:0.75rem\" loading=\"lazy\"></iframe>\n<!-- /wp:html -->";
			case 'testimonial-carousel':
				return $this->testimonials( $s['slides'] ?? array() );
			case 'posts':
				if ( 'by_id' === ( $s['posts_post_type'] ?? '' ) ) {
					return $this->cards( $s );
				}
				$this->notes[] = 'Left out an automatic list of posts. Add a Query block by hand.';
				return '';
			case 'call-to-action':
				return implode(
					"\n\n",
					array_filter(
						array(
							$this->image( $s['bg_image'] ?? array(), array() ),
							empty( $s['title'] ) ? '' : $this->heading( esc_html( $s['title'] ) ),
							$this->text( $s['description'] ?? '' ),
							empty( $s['button'] ) ? '' : $this->buttons( array( array( 'text' => $s['button'] ) + $s ) ),
						)
					)
				);
		}
		$this->notes[] = "Left out a \"{$widget['widgetType']}\" widget. Add it by hand.";
		return '';
	}

	/**
	 * The page's main heading, the first time it's asked for.
	 */
	private function title() {
		$title            = $this->page_title;
		$this->page_title = '';
		return $title ? $this->heading( esc_html( $title ), 1, 'x-large' ) . "\n\n" : '';
	}

	private function heading( $html, $level = 2, $size = 'large' ) {
		$attrs = wp_json_encode( array_filter( array( 'level' => 2 === $level ? null : $level, 'fontSize' => $size ) ) );
		return "<!-- wp:heading $attrs -->\n<h$level class=\"wp-block-heading has-$size-font-size\">$html</h$level>\n<!-- /wp:heading -->";
	}

	private function linked( $html, $settings ) {
		$url = $settings['link']['url'] ?? '';
		return $url ? '<a href="' . esc_url( $url ) . "\">$html</a>" : $html;
	}

	/**
	 * Convert rich text to paragraph, heading and list blocks.
	 */
	private function text( $html ) {
		$html = str_replace( array( "\r", '&nbsp;', "\xC2\xA0" ), array( '', ' ', ' ' ), $html );
		$html = preg_replace( '#</?(div|span)[^>]*>#i', '', $html );
		$html = str_ireplace( '</br>', '<br>', $html );
		$html = wp_kses( $html, array_fill_keys( array( 'strong', 'b', 'em', 'i', 'br', 'p', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ), array() ) + array( 'a' => array( 'href' => true ) ) );
		$html = wpautop( trim( $html ) );

		$blocks = array();
		preg_match_all( '#<(p|h[1-6]|ul|ol)>(.*?)</\1>#is', $html, $parts, PREG_SET_ORDER );
		foreach ( $parts as list( , $tag, $inner ) ) {
			$inner = trim( preg_replace( array( '#\s*<br ?/?>\s*#i', '/[ \t\n]+/' ), array( '<br>', ' ' ), $inner ) );
			$inner = trim( preg_replace( '#^(<br>)+|(<br>)+$#', '', $inner ) );
			if ( '' === trim( wp_strip_all_tags( $inner ) ) ) {
				continue;
			}
			$tag = strtolower( $tag );
			if ( 'p' === $tag ) {
				$blocks[] = "<!-- wp:paragraph -->\n<p>$inner</p>\n<!-- /wp:paragraph -->";
			} elseif ( 'h' === $tag[0] ) {
				$blocks[] = $this->heading( $inner, 3, 'medium' );
			} else {
				preg_match_all( '#<li>(.*?)</li>#is', $inner, $items );
				$items    = array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>" . trim( $i ) . "</li>\n<!-- /wp:list-item -->", $items[1] );
				$blocks[] = '<!-- wp:list ' . ( 'ol' === $tag ? '{"ordered":true} ' : '' ) . "-->\n<$tag class=\"wp-block-list\">" . implode( "\n\n", $items ) . "</$tag>\n<!-- /wp:list -->";
			}
		}
		$before = preg_replace( '/\W+/u', '', wp_strip_all_tags( $html ) );
		$after  = preg_replace( '/\W+/u', '', wp_strip_all_tags( implode( '', $blocks ) ) );
		if ( $before !== $after ) {
			$this->notes[] = 'Some text may be missing near: ' . substr( wp_strip_all_tags( $html ), 0, 60 );
		}
		return implode( "\n\n", $blocks );
	}

	private function image( $image, $settings ) {
		$id  = (int) ( $image['id'] ?? 0 );
		$url = $id ? wp_get_attachment_image_url( $id, 'large' ) : ( $image['url'] ?? '' );
		if ( ! $url ) {
			$this->notes[] = "Left out an image that isn't in the media library.";
			return '';
		}
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$this->notes[] = 'No description (alt text) for ' . wp_basename( $url );
		}
		$link  = 'custom' === ( $settings['link_to'] ?? '' ) ? ( $settings['link']['url'] ?? '' ) : '';
		$img   = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . ( $id ? " class=\"wp-image-$id\"" : '' ) . '/>';
		$attrs = wp_json_encode( array_filter( array( 'id' => $id, 'sizeSlug' => 'large', 'linkDestination' => $link ? 'custom' : 'none' ) ) );
		return "<!-- wp:image $attrs -->\n<figure class=\"wp-block-image size-large\">" . ( $link ? '<a href="' . esc_url( $link ) . "\">$img</a>" : $img ) . "</figure>\n<!-- /wp:image -->";
	}

	/**
	 * Convert a run of buttons. Jump links repeated down the page are left out.
	 */
	private function buttons( $buttons ) {
		if ( ! $buttons ) {
			return '';
		}
		$jumps = array_filter( $buttons, fn( $b ) => str_starts_with( $b['link']['url'] ?? '', '#' ) );
		if ( count( $jumps ) === count( $buttons ) ) {
			if ( $this->has_jump_links ) {
				$this->notes[] = 'Left out repeated rows of jump links.';
				return '';
			}
			$this->has_jump_links = true;
		}
		$html = array();
		foreach ( $buttons as $b ) {
			$href   = empty( $b['link']['url'] ) ? '' : ' href="' . esc_url( $b['link']['url'] ) . '"';
			$html[] = "<!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\"$href>" . esc_html( $b['text'] ?? '' ) . "</a></div>\n<!-- /wp:button -->";
		}
		return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . implode( "\n\n", $html ) . "</div>\n<!-- /wp:buttons -->";
	}

	/**
	 * Show a testimonial slider as a grid, so every quote can be read.
	 */
	private function testimonials( $slides ) {
		$html = array();
		foreach ( $slides as $slide ) {
			$cite   = implode( '<br>', array_filter( array( esc_html( $slide['name'] ?? '' ), esc_html( $slide['title'] ?? '' ) ) ) );
			$text   = esc_html( trim( $slide['content'] ?? '', " \n“”\"" ) );
			$html[] = "<!-- wp:quote {\"fontSize\":\"base\"} -->\n<blockquote class=\"wp-block-quote has-base-font-size\"><!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph --><cite>$cite</cite></blockquote>\n<!-- /wp:quote -->";
		}
		$this->notes[] = 'Turned a testimonial slider into a grid of quotes, without the small photos.';
		return "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"grid\",\"minimumColumnWidth\":\"20rem\"}} -->\n<div class=\"wp-block-group alignwide\">" . implode( "\n\n", $html ) . "</div>\n<!-- /wp:group -->";
	}

	/**
	 * Turn a hand-picked list of pages into linked photo cards.
	 */
	private function cards( $settings ) {
		$pages = get_posts(
			array(
				'post_type'   => 'any',
				'post__in'    => array_map( 'intval', $settings['posts_posts_ids'] ?? array() ),
				'orderby'     => 'menu_order' === ( $settings['posts_orderby'] ?? '' ) ? array( 'menu_order' => 'ASC', 'title' => 'ASC' ) : 'post__in',
				'numberposts' => -1,
			)
		);
		$html  = array();
		foreach ( $pages as $page ) {
			$url   = get_permalink( $page );
			$id    = (int) get_post_thumbnail_id( $page );
			$title = '<a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $page ) ) . '</a>';
			$image = '';
			if ( $id ) {
				// The title below says where the link goes, so the photo needs no description.
				$src   = esc_url( wp_get_attachment_image_url( $id, 'large' ) );
				$image = "<!-- wp:image {\"id\":$id,\"aspectRatio\":\"1\",\"scale\":\"cover\",\"sizeSlug\":\"large\",\"linkDestination\":\"custom\",\"style\":{\"border\":{\"radius\":\"0.75rem\"}}} -->\n<figure class=\"wp-block-image size-large has-custom-border\"><a href=\"" . esc_url( $url ) . "\"><img src=\"$src\" alt=\"\" class=\"wp-image-$id\" style=\"border-radius:0.75rem;aspect-ratio:1;object-fit:cover\"/></a></figure>\n<!-- /wp:image -->\n\n";
			} else {
				$this->notes[] = "No photo for the \"{$page->post_title}\" card.";
			}
			$html[] = "<!-- wp:group {\"className\":\"link-card\",\"style\":{\"spacing\":{\"blockGap\":\"0.75rem\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group link-card\">$image" . $this->heading( $title, 2, 'medium' ) . "</div>\n<!-- /wp:group -->";
		}
		$missing = count( $settings['posts_posts_ids'] ?? array() ) - count( $pages );
		if ( $missing ) {
			$this->notes[] = "$missing page(s) in a card list are no longer published.";
		}
		return "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"grid\",\"columnCount\":3,\"minimumColumnWidth\":\"16rem\"}} -->\n<div class=\"wp-block-group alignwide\">" . implode( "\n\n", $html ) . "</div>\n<!-- /wp:group -->";
	}

	private function section( $inner, $anchor, $background ) {
		$style = array(
			'align'  => 'full',
			'style'  => array(
				'spacing' => array(
					'padding' => array( 'top' => 'var:preset|spacing|x-large', 'bottom' => 'var:preset|spacing|x-large', 'right' => 'var:preset|spacing|medium', 'left' => 'var:preset|spacing|medium' ),
					'margin'  => array( 'top' => '0', 'bottom' => '0' ),
				),
			),
			'layout' => array( 'type' => 'constrained' ),
		);
		$class = 'wp-block-group alignfull';
		if ( $background ) {
			$style['backgroundColor'] = $background;
			$class                   .= " has-$background-background-color has-background";
		}
		$id = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
		return '<!-- wp:group ' . wp_json_encode( $style, JSON_UNESCAPED_SLASHES ) . " -->\n<div$id class=\"$class\" style=\"margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)\">$inner</div>\n<!-- /wp:group -->";
	}

	/**
	 * Keep this computer's address out of the file.
	 */
	private function portable_urls( $html ) {
		$home = preg_quote( home_url(), '#' );
		return preg_replace_callback(
			"#(href|src)=\"$home([^\"]*)\"#",
			fn( $m ) => "$m[1]=\"<?php echo esc_url( home_url( '" . ( $m[2] ?: '/' ) . "' ) ); ?>\"",
			$html
		);
	}
}

\WP_CLI::add_command( 'chs convert-page', __NAMESPACE__ . '\Convert_Page_Command' );
