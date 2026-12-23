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

/**
 * Note whether WordPress is showing one of our block templates.
 *
 * @param string $template Template file about to load.
 */
function note_block_template( $template ) {
	$GLOBALS['chs_is_block_template'] = ABSPATH . WPINC . '/template-canvas.php' === $template;
	return $template;
}
add_filter( 'template_include', __NAMESPACE__ . '\note_block_template', PHP_INT_MAX );

/**
 * Keep Elementor's styles and scripts off pages that aren't built with it.
 *
 * Can go once Elementor is removed.
 */
function dequeue_elementor() {
	if ( empty( $GLOBALS['chs_is_block_template'] ) ) {
		return;
	}
	if ( is_singular() && 'builder' === get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true ) ) {
		return;
	}
	foreach ( array( wp_styles(), wp_scripts() ) as $assets ) {
		foreach ( $assets->queue as $handle ) {
			$src = $assets->registered[ $handle ]->src ?? '';
			if ( str_starts_with( $handle, 'elementor' ) || preg_match( '#/(plugins|uploads)/elementor#', (string) $src ) ) {
				$assets->dequeue( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\dequeue_elementor', PHP_INT_MAX );
add_action( 'wp_print_styles', __NAMESPACE__ . '\dequeue_elementor' ); // Elementor adds its fonts and icons late.
add_action( 'wp_footer', __NAMESPACE__ . '\dequeue_elementor', 11 );
