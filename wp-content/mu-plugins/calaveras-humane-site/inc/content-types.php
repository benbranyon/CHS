<?php
/**
 * Dog and Cat post types, and the Status taxonomy they share.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

const ANIMAL_POST_TYPES = array( 'dog', 'cat' );

// Raise this after changing slugs, URLs or the default statuses below.
const CONTENT_TYPES_VERSION = '2';

/**
 * Register the Dog and Cat post types.
 */
function register_animal_post_types() {
	register_animal_post_type( 'dog', 'Dog', 'Dogs', 'dogs', 20 );
	register_animal_post_type( 'cat', 'Cat', 'Cats', 'cats', 21 );
}
add_action( 'init', __NAMESPACE__ . '\register_animal_post_types' );

/**
 * Register one animal post type. Dogs and cats share the same settings.
 *
 * @param string $post_type Post type key.
 * @param string $singular  Singular label.
 * @param string $plural    Plural label.
 * @param string $url       URL base, also used for the archive page.
 * @param int    $position  Admin menu position.
 */
function register_animal_post_type( $post_type, $singular, $plural, $url, $position ) {
	$singular_lower = strtolower( $singular );
	$plural_lower   = strtolower( $plural );

	register_post_type(
		$post_type,
		array(
			'labels'        => array(
				'name'                  => $plural,
				'singular_name'         => $singular,
				'add_new'               => "Add New $singular",
				'add_new_item'          => "Add New $singular",
				'edit_item'             => "Edit $singular",
				'new_item'              => "New $singular",
				'view_item'             => "View $singular",
				'view_items'            => "View $plural",
				'search_items'          => "Search $plural",
				'not_found'             => "No $plural_lower found.",
				'not_found_in_trash'    => "No $plural_lower found in Trash.",
				'all_items'             => "All $plural",
				'archives'              => $plural,
				'featured_image'        => 'Main photo',
				'set_featured_image'    => 'Set main photo',
				'remove_featured_image' => 'Remove main photo',
				'use_featured_image'    => 'Use as main photo',
				'item_published'        => "$singular published.",
				'item_updated'          => "$singular updated.",
				'item_link'             => "$singular Link",
				'item_link_description' => "A link to a $singular_lower.",
			),
			'public'        => true,
			'has_archive'   => $url,
			'rewrite'       => array(
				'slug'       => $url,
				'with_front' => false,
			),
			// WordPress already uses "cat" in URLs for category IDs, so the default
			// query var would make every single cat page a 404.
			'query_var'     => "chs_$post_type",
			'menu_icon'     => 'dashicons-pets',
			'menu_position' => $position,
			'show_in_rest'  => true, // Needed for the block editor.
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}

/**
 * Register the Status taxonomy (Available, Pending, Adopted).
 */
function register_animal_status() {
	register_taxonomy(
		'animal_status',
		ANIMAL_POST_TYPES,
		array(
			'labels'            => array(
				'name'          => 'Statuses',
				'singular_name' => 'Status',
				'menu_name'     => 'Statuses',
				'all_items'     => 'All Statuses',
				'edit_item'     => 'Edit Status',
				'view_item'     => 'View Status',
				'update_item'   => 'Update Status',
				'add_new_item'  => 'Add New Status',
				'new_item_name' => 'New Status Name',
				'search_items'  => 'Search Statuses',
				'not_found'     => 'No statuses found.',
			),
			'public'            => true,
			'hierarchical'      => true, // Shows a list to pick from instead of a tag box.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'animal-status',
				'with_front' => false,
			),
			// Used when an animal is published without a status.
			'default_term'      => array(
				'name' => 'Available',
				'slug' => 'available',
			),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_animal_status' );

/**
 * Give the Adopted listing a friendlier address: /adoptions/.
 */
function add_adoptions_address() {
	add_rewrite_rule( '^adoptions/?$', 'index.php?animal_status=adopted', 'top' );
	add_rewrite_rule( '^adoptions/page/([0-9]+)/?$', 'index.php?animal_status=adopted&paged=$matches[1]', 'top' );
}
add_action( 'init', __NAMESPACE__ . '\add_adoptions_address' );

/**
 * Use /adoptions/ wherever WordPress links to the Adopted status.
 *
 * @param string   $link     Term address.
 * @param \WP_Term $term     Term.
 * @param string   $taxonomy Taxonomy.
 */
function use_adoptions_address( $link, $term, $taxonomy ) {
	return 'animal_status' === $taxonomy && 'adopted' === $term->slug ? home_url( '/adoptions/' ) : $link;
}
add_filter( 'term_link', __NAMESPACE__ . '\use_adoptions_address', 10, 3 );

/**
 * Create the other statuses and refresh permalinks, once per version.
 * Must-use plugins have no activation hook, so this runs on init instead.
 */
function install_content_types() {
	if ( get_option( 'chs_content_types_version' ) === CONTENT_TYPES_VERSION ) {
		return;
	}

	foreach ( array( 'pending' => 'Pending', 'adopted' => 'Adopted' ) as $slug => $name ) {
		if ( ! term_exists( $slug, 'animal_status' ) ) {
			wp_insert_term( $name, 'animal_status', array( 'slug' => $slug ) );
		}
	}

	flush_rewrite_rules( false );
	update_option( 'chs_content_types_version', CONTENT_TYPES_VERSION );
}
add_action( 'init', __NAMESPACE__ . '\install_content_types', 99 );
