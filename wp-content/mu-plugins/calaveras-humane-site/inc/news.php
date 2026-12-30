<?php
/**
 * News posts.
 *
 * Every regular post is news now that dogs and cats have their own post types, so
 * posts don't use categories. The old categories stay in the database, unused.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

/**
 * Take categories off posts: the editor panel, the list column and the menu item.
 */
function remove_post_categories() {
	unregister_taxonomy_for_object_type( 'category', 'post' );
}
add_action( 'init', __NAMESPACE__ . '\remove_post_categories' );

/**
 * Show every post in the news lists. The lists on the homepage and the News page
 * were saved with a News & Events category filter, which would hide new posts.
 *
 * @param array $query Query the block is about to run.
 */
function ignore_category_filter( $query ) {
	if ( 'post' === ( $query['post_type'] ?? '' ) && ! empty( $query['tax_query'] ) ) {
		$query['tax_query'] = array_filter(
			$query['tax_query'],
			static function ( $filter ) {
				return ! is_array( $filter ) || 'category' !== ( $filter['taxonomy'] ?? '' );
			}
		);
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', __NAMESPACE__ . '\ignore_category_filter' );
