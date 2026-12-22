<?php
/**
 * Calaveras Humane Society Site (must-use plugin).
 *
 * Content structure for the CHS site: post types and taxonomies (inc/) and
 * ACF field groups (acf-json/). Loaded by
 * mu-plugins/load-calaveras-humane-site.php. The fields need ACF active.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

const DIR = __DIR__;

/**
 * Save ACF field groups as JSON in this plugin, so they live in git and
 * deploy with the code.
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

// Load everything in inc/.
foreach ( glob( DIR . '/inc/*.php' ) ?: array() as $file ) {
	require_once $file;
}
