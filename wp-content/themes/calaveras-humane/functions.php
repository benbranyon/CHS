<?php
/**
 * Calaveras Humane Society child theme.
 *
 * Post types, taxonomies and fields live in the site plugin, not here,
 * so the content doesn't depend on the theme.
 *
 * @package CalaverasHumane
 */

namespace CalaverasHumane;

defined( 'ABSPATH' ) || exit;

/**
 * Load the child stylesheet after Ollie's.
 */
function enqueue_styles() {
	wp_enqueue_style(
		'calaveras-humane',
		get_stylesheet_uri(),
		array( 'ollie' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_styles' );

/**
 * Load per-block styles from assets/css/{namespace}-{block}.css,
 * e.g. core-button.css styles core/button. Only loads where the block is used.
 */
function enqueue_block_styles() {
	foreach ( glob( get_stylesheet_directory() . '/assets/css/*.css' ) as $file ) {
		$name  = basename( $file, '.css' );
		$parts = explode( '-', $name, 2 );
		if ( count( $parts ) !== 2 ) {
			continue;
		}
		wp_enqueue_block_style(
			$parts[0] . '/' . $parts[1],
			array(
				'handle' => 'calaveras-humane-' . $name,
				'src'    => get_stylesheet_directory_uri() . '/assets/css/' . $name . '.css',
				'path'   => $file,
				'ver'    => wp_get_theme()->get( 'Version' ),
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\enqueue_block_styles' );

/**
 * Keep animal cards lined up when an animal has no photo.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function add_photo_placeholder( $html, $block ) {
	$is_card = ! empty( $block['attrs']['isLink'] ) && in_array( get_post_type(), array( 'dog', 'cat' ), true );
	if ( '' === trim( $html ) && $is_card ) {
		return '<div class="wp-block-post-featured-image animal-photo-placeholder">No photo yet</div>';
	}
	return $html;
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\add_photo_placeholder', 10, 2 );
