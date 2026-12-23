<?php
/**
 * What the Dogs, Cats and Recent Adoptions pages list.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

/**
 * Leave adopted animals out of /dogs/ and /cats/.
 *
 * @param \WP_Query $query Query about to run.
 */
function filter_animal_listings( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( ANIMAL_POST_TYPES ) ) {
		$query->set( 'posts_per_page', 24 );
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'animal_status',
					'field'    => 'slug',
					'terms'    => array( 'available', 'pending' ),
				),
			)
		);
	} elseif ( $query->is_tax( 'animal_status', 'adopted' ) ) {
		$query->set( 'posts_per_page', 24 );
		$query->set( 'chs_newest_adoptions', true );
	}
}
add_action( 'pre_get_posts', __NAMESPACE__ . '\filter_animal_listings' );

/**
 * Sort adoptions by adoption date, or by post date when that's blank.
 *
 * @param array     $clauses SQL clauses.
 * @param \WP_Query $query   Current query.
 */
function sort_by_adoption_date( $clauses, $query ) {
	if ( ! $query->get( 'chs_newest_adoptions' ) ) {
		return $clauses;
	}
	global $wpdb;
	$clauses['join']   .= " LEFT JOIN $wpdb->postmeta chs_adopted ON chs_adopted.post_id = $wpdb->posts.ID AND chs_adopted.meta_key = 'adoption_date'";
	$clauses['orderby'] = "COALESCE(NULLIF(chs_adopted.meta_value, ''), DATE_FORMAT($wpdb->posts.post_date, '%Y%m%d')) DESC, $wpdb->posts.post_date DESC";
	return $clauses;
}
add_filter( 'posts_clauses', __NAMESPACE__ . '\sort_by_adoption_date', 10, 2 );
