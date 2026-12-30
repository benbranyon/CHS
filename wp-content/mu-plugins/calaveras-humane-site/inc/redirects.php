<?php
/**
 * Redirects from old addresses.
 *
 * Covers pages retired in the rebuild (kept as drafts) and the rules from the
 * old site's Redirection plugin, which this file replaces. Old animal posts are
 * matched by name, so they aren't listed.
 *
 * A redirect only runs when its address would be "page not found" or an old
 * category listing, so publishing an old page again turns its redirect off.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

/**
 * New address => old paths. An old path also covers any addresses under it,
 * unless one of those is listed separately.
 */
const REDIRECTS = array(
	'/dogs/' => array(
		'animals/available-dogs',
		'category/available-dogs',
	),
	'/cats/' => array(
		'animals/adopt/kitten-catalog',
		'animals/available-cats',
		'category/available-cats',
		'kitten-season-has-arrived',
	),
	'/adoptions/' => array(
		'animals/recent-cat-adoptions',
		'animals/recent-pet-adoptions', // And 16 monthly pages.
		'category/recent-animal-adoption',
		'new-home',
		'new-homes',
	),
	'/animals/' => array(
		'hamilton', // A hamster, so there's no dog or cat page.
		'animals/adopt',
		'animals/small-animals',
	),
	'/services/' => array(
		'f-o-f-feed-ferals',
		'feeding-stray-cats',
		'food-needed',
		'friendly-ferals-need-a-home',
		'if-you-feed-feral-cats',
		'pet-food-bank-opens',
		'pet-food-bank-update',
		'services/feral-feline-project',
	),
	'/help-the-animals/' => array(
		'help-the-animals/betty-white-challenge',
		'help-the-animals/giving-tuesday-2025',
		'help-the-animals/valentines-day-donations',
		'wooftrax-walk-for-the-animals',
	),
	'/help-the-animals/make-a-donation/' => array(
		'donate',
		'help-the-animals/donate',
		'help-the-animals/donate-online',
		'help-the-animals/donation',
	),
	'/help-the-animals/small-blankets/' => array(
		'kitty-knitters-needed',
	),
	'/volunteer-to-help/' => array(
		'volunteer',
		'volunteer-to-help/foster-program',
		'volunteer-to-help/volunteer',
	),
	'/where-why/' => array(
		'where-why/chs-faq',
		'where-why/organizational-information',
	),
	'/where-why/#contact' => array(
		'we-have-new-hours-now',
		'where-why/contact',
	),
	'/where-why/#newsletter' => array(
		'news/newsletter',
		'our-e-newsletter',
	),
	'/thank-you/' => array(
		'animals/thank-you-chs-heroes',
		'bissell-pet-foundation-grant',
		'calaveras-community-foundation',
		'calaveras-county-frog-jump-employees',
		'formula-drive-thank',
		'gratitude',
		'gratitude-1',
		'hadean-seidon',
		'judy-bigelow-knits-and-contributes-blankets',
		'kitten-formula-drive-2020',
		'kitten-season',
		'linda-burns',
		'office-of-education',
		'thank-you-calaveras-chamber-of-commerce',
		'thank-you-calaveras-community-foundation',
		'thank-you-jackson-creek-veterinary-clinic-and-blue-oaks-veterinary-hospital',
		'thank-you-native-daughters-of-the-golden-west',
		'thank-you-to-richard-hurkman',
		'thank-you-women-of-the-moose-ebbetts-pass',
		'thank-you/chs-heroes-2020',
		'thank-you/gratitude-2020',
		'thank-you/gratitude-2021',
		'thank-you/thank-you-2021-volunteers',
		'thanks-to-tractor-supply-company',
		'the-gift-of-giving',
		'toy-drive',
		'what-about-tomorrow',
	),
	'/news-events/' => array(
		'2018-year-review',
		'category/news-events',
		'category/uncategorized',
		'news',
		'our-40th-anniversary',
	),
	'/the-new-shelter-is-open/' => array(
		'angels-camp-shelter',
		'catio-installation',
		'common-area-for-dogs',
		'hi-honkers',
		'history-shelter',
		'news-about-our-opening',
		'our-new-lobby',
		'paving-driveway',
		'small-animal-room',
		'they-can-strut-on-the-catwalk',
		'tiny-office',
		'we-bought-a-building',
	),
	'/spay-one-cat-or-dog/' => array(
		'have-her-spayed',
		'spay-or-neuter',
		'want-to-save-sixteen-dogs',
		'what-would-you-do',
	),
	'/a-successful-pet-food-bank-drive-through/' => array(
		'food-bank-drive-thru-on-saturday',
	),
	'/' => array(
		'animals/lost-found',
		'animals/lost-found__trashed',
		'cat-lost-in-arnold',
		'category/lost-pets',
	),
);

/**
 * Send /name/, where animals used to be, to /dogs/name/ or /cats/name/.
 */
function redirect_old_animal() {
	$name = strtok( $GLOBALS['wp']->request, '/' );
	if ( ! $name || ! is_404() ) {
		return;
	}
	$animals = get_posts(
		array(
			'post_type'   => ANIMAL_POST_TYPES,
			'name'        => $name,
			'numberposts' => 1,
		)
	);
	if ( $animals ) {
		wp_safe_redirect( get_permalink( $animals[0] ), 301 );
		exit;
	}
}

/**
 * Send visitors from an old address to the page that replaced it.
 */
function redirect_old_addresses() {
	if ( ! is_404() && ! is_category() ) {
		return;
	}
	$new_by_old = array();
	foreach ( REDIRECTS as $new => $old_paths ) {
		$new_by_old += array_fill_keys( $old_paths, $new );
	}
	// Try the full path, then each path above it.
	$path = trim( $GLOBALS['wp']->request, '/' );
	while ( '' !== $path && '.' !== $path ) {
		if ( isset( $new_by_old[ $path ] ) ) {
			wp_safe_redirect( home_url( $new_by_old[ $path ] ), 301 );
			exit;
		}
		$path = dirname( $path );
	}
	redirect_old_animal();
}
// Before WordPress guesses at a similar address (priority 10).
add_action( 'template_redirect', __NAMESPACE__ . '\redirect_old_addresses', 1 );
