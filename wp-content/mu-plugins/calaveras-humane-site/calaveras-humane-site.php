<?php
/**
 * Calaveras Humane Society Site (must-use plugin).
 *
 * Content structure for the CHS site: ACF post types, taxonomies and fields
 * (saved as JSON), plus small site tweaks. Loaded by
 * mu-plugins/load-calaveras-humane-site.php. Needs ACF active.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

const DIR = __DIR__;

/**
 * Save ACF field groups, post types and taxonomies as JSON in this plugin,
 * so the content structure lives in git and deploys with the code.
 */
add_filter(
	'acf/settings/save_json',
	function () {
		return DIR . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		// Drop ACF's default (the theme folder) so JSON only loads from here.
		unset( $paths[0] );
		$paths[] = DIR . '/acf-json';
		return $paths;
	}
);

// Load everything in inc/ (query tweaks, block bindings, etc. go here later).
foreach ( glob( DIR . '/inc/*.php' ) ?: array() as $file ) {
	require_once $file;
}
