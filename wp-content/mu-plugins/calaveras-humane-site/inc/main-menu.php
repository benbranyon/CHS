<?php
/**
 * The main menu in the site header.
 *
 * Staff edit it in Appearance > Editor > Navigation > Main Menu. The links below
 * are only its starting point: once the menu exists, changing them does nothing.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

const MAIN_MENU_SLUG = 'chs-main-menu';

/**
 * ID of the editable menu, or 0 if it doesn't exist or isn't published.
 */
function get_main_menu_id() {
	$menu = get_page_by_path( MAIN_MENU_SLUG, OBJECT, 'wp_navigation' );

	return $menu && 'publish' === $menu->post_status ? $menu->ID : 0;
}

/**
 * The starting links, as blocks. The header also uses them if the menu is missing.
 */
function get_default_main_menu() {
	// Menu names with links under them only open the menu, so each menu starts
	// with a link to its main page.
	$menu = array(
		array(
			'Animals',
			'/animals/',
			array(
				'Our Animals'                   => '/animals/',
				'Dogs'                          => '/dogs/',
				'Cats'                          => '/cats/',
				'Surrender a Pet for Re-Homing' => '/animals/surrender/',
				'Recent Adoptions'              => '/adoptions/',
			),
		),
		array(
			'Services',
			'/services/',
			array(
				'All Services'                   => '/services/',
				'Pet Guardian Program'           => '/services/pet-guardian-program/',
				'Free Pets for Veterans'         => '/services/pets-veterans/',
				'Senior Pets for Senior Citizens' => '/services/seniors-for-seniors/',
			),
		),
		array(
			'Donations',
			'/help-the-animals/',
			array(
				'Ways to Give'             => '/help-the-animals/',
				'Make a Donation'          => '/help-the-animals/make-a-donation/',
				'Monthly Donations'        => '/help-the-animals/give-monthly/',
				'Sponsor Foster Care Pets' => '/help-the-animals/sponsor-a-foster-cat/',
				'Car Donation'             => '/help-the-animals/car-donation/',
				'Small Blankets'           => '/help-the-animals/small-blankets/',
				'Shopping Partners'        => '/help-the-animals/donate-at-no-cost-while-shopping/',
				'Our Amazon Wish List'     => '/help-the-animals/wish-list/',
			),
		),
		array( 'Volunteer', '/volunteer-to-help/', array() ),
		array(
			'About Us',
			'/where-why/',
			array(
				'About CHS'          => '/where-why/',
				'Contact Us'         => '/where-why/#contact',
				'Newsletter Sign Up' => '/where-why/#newsletter',
				'Our Organization'   => '/where-why/#organization',
			),
		),
		array( 'Gratitude', '/thank-you/', array() ),
		array( 'News', '/news-events/', array() ),
	);

	$link = static function ( $label, $path ) {
		return wp_json_encode(
			array(
				'label' => $label,
				'url'   => home_url( $path ),
				'kind'  => 'custom',
			),
			JSON_UNESCAPED_SLASHES
		);
	};

	$blocks = '';
	foreach ( $menu as list( $label, $path, $children ) ) {
		if ( ! $children ) {
			$blocks .= '<!-- wp:navigation-link ' . $link( $label, $path ) . " /-->\n";
			continue;
		}
		$blocks .= '<!-- wp:navigation-submenu ' . $link( $label, $path ) . " -->\n";
		foreach ( $children as $child_label => $child_path ) {
			$blocks .= '<!-- wp:navigation-link ' . $link( $child_label, $child_path ) . " /-->\n";
		}
		$blocks .= "<!-- /wp:navigation-submenu -->\n";
	}

	return $blocks;
}

/**
 * Create the menu the first time an administrator opens wp-admin.
 */
function create_main_menu() {
	if ( wp_doing_ajax() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( get_page_by_path( MAIN_MENU_SLUG, OBJECT, 'wp_navigation' ) ) {
		return;
	}

	wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Main Menu',
			'post_name'    => MAIN_MENU_SLUG,
			'post_content' => wp_slash( get_default_main_menu() ),
		)
	);
}
add_action( 'admin_init', __NAMESPACE__ . '\create_main_menu' );

/**
 * The menu is on every page, so clear the whole LiteSpeed cache when it changes.
 */
function purge_cache_after_menu_change() {
	do_action( 'litespeed_purge_all' );
}
add_action( 'save_post_wp_navigation', __NAMESPACE__ . '\purge_cache_after_menu_change' );
