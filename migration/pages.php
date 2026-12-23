<?php
/**
 * WP-CLI command that puts a page from migration/pages/ on the site.
 *
 * @package CalaverasHumaneSite
 */

/**
 * Replace an Elementor page with its block version.
 *
 * The old layout stays in _elementor_data. The page stops using Elementor.
 *
 * ## OPTIONS
 *
 * <page>
 * : File name in migration/pages/, without .php. "home" is the front page.
 * Otherwise, the page's path. The file is named after its last part.
 *
 * [--force]
 * : Replace the page even if someone edited it since the last build.
 */
WP_CLI::add_command(
	'chs build-page',
	function ( $args, $flags ) {
		$file = __DIR__ . '/pages/' . sanitize_file_name( basename( $args[0] ) ) . '.php';
		$page = 'home' === $args[0] ? get_post( get_option( 'page_on_front' ) ) : get_page_by_path( $args[0] );
		if ( ! is_file( $file ) || ! $page ) {
			WP_CLI::error( 'No such page or file.' );
		}
		$last = get_post_meta( $page->ID, '_chs_page_hash', true );
		if ( $last && md5( $page->post_content ) !== $last && empty( $flags['force'] ) ) {
			WP_CLI::error( 'Someone edited this page since the last build. Use --force to replace their version.' );
		}

		ob_start();
		require $file;
		$content = trim( ob_get_clean() );

		kses_remove_filters();
		$result = wp_update_post(
			wp_slash(
				array(
					'ID'            => $page->ID,
					'post_content'  => $content,
					'page_template' => 'page-no-title',
				)
			),
			true
		);
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result );
		}
		delete_post_meta( $page->ID, '_elementor_edit_mode' );
		update_post_meta( $page->ID, '_chs_page_hash', md5( get_post( $page->ID )->post_content ) );
		WP_CLI::success( "Built {$page->post_title}: " . get_permalink( $page ) );
	}
);
