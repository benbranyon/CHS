<?php
/**
 * Redirects for pages retired in the rebuild.
 *
 * The old pages are kept as drafts. A redirect only runs when its address would
 * be "page not found", so publishing an old page again turns its redirect off.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

/**
 * Old path => new path. Each one also covers any pages under the old path.
 */
const RETIRED_PAGES = array(
	'animals/available-dogs'                    => '/dogs/',
	'animals/available-cats'                    => '/cats/',
	'animals/recent-pet-adoptions'              => '/animal-status/adopted/', // And 16 monthly pages.
	'animals/small-animals'                     => '/animals/',
	'animals/thank-you-chs-heroes'              => '/thank-you/',
	'gratitude'                                 => '/thank-you/',
	'gratitude-1'                               => '/thank-you/',
	'help-the-animals/betty-white-challenge'    => '/help-the-animals/',
	'help-the-animals/giving-tuesday-2025'      => '/help-the-animals/',
	'help-the-animals/valentines-day-donations' => '/help-the-animals/',
);

/**
 * Send visitors from a retired page to the page that replaced it.
 */
function redirect_retired_pages() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( $GLOBALS['wp']->request, '/' ) . '/';
	foreach ( RETIRED_PAGES as $old => $new ) {
		if ( str_starts_with( $path, $old . '/' ) ) {
			wp_safe_redirect( home_url( $new ), 301 );
			exit;
		}
	}
}
// Before WordPress guesses at a similar address (priority 10).
add_action( 'template_redirect', __NAMESPACE__ . '\redirect_retired_pages', 1 );
