<?php
/**
 * Titles and descriptions for dogs and cats on Facebook and in Google.
 *
 * Yoast prints the tags. This fills them from the animal's write-up. Anything
 * typed into Yoast's own boxes on an animal is used instead.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

/**
 * The animal whose page is being viewed, or 0.
 */
function get_viewed_animal_id() {
	return is_singular( ANIMAL_POST_TYPES ) && ! post_password_required() ? get_queried_object_id() : 0;
}

/**
 * A short, plain description of an animal.
 *
 * @param int $id Post ID.
 */
function get_animal_description( $id ) {
	$name = html_entity_decode( get_the_title( $id ), ENT_QUOTES );

	// Keep words apart where a line or paragraph ends.
	$text = preg_replace( '#<br\s*/?>|</(p|li|h[1-6])>#i', ' ', get_post_field( 'post_content', $id ) );
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( $text ) ), ENT_QUOTES );
	// Emoji take up room and show as boxes in some places.
	$text = preg_replace( '/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{FE0F}\x{200D}\x{20E3}]/u', '', $text ) ?? $text;
	$text = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) );
	// Some write-ups open with just the name, as in "LINC! Linc is...".
	$text = preg_replace( '/^' . preg_quote( $name, '/' ) . '\s*[!.:]+\s+(?=\S)/iu', '', $text ) ?? $text;

	if ( '' === $text ) {
		return has_term( 'adopted', 'animal_status', $id )
			? "$name found a home through Calaveras Humane Society in Angels Camp, California."
			: "Meet $name at Calaveras Humane Society in Angels Camp, California.";
	}
	if ( mb_strlen( $text ) <= 155 ) {
		return $text;
	}
	$text = mb_substr( $text, 0, 155 );
	$text = mb_substr( $text, 0, mb_strrpos( $text, ' ' ) ?: 155 );
	$text = preg_replace( '/[\s,;:–—-]+$/u', '', $text );
	return preg_match( '/[.!?]$/', $text ) ? $text : $text . '…';
}

/**
 * Use the write-up as the description, unless one was typed into Yoast.
 *
 * @param string $description Description from Yoast.
 */
function filter_animal_description( $description ) {
	$id = get_viewed_animal_id();
	if ( ! $id || get_post_meta( $id, '_yoast_wpseo_metadesc', true ) ) {
		return $description;
	}
	if ( 'wpseo_opengraph_desc' === current_filter() && get_post_meta( $id, '_yoast_wpseo_opengraph-description', true ) ) {
		return $description;
	}
	return get_animal_description( $id );
}
add_filter( 'wpseo_metadesc', __NAMESPACE__ . '\filter_animal_description' );
add_filter( 'wpseo_opengraph_desc', __NAMESPACE__ . '\filter_animal_description' );

/**
 * A short title for shares, which leaves Facebook more room for the description.
 *
 * @param string $title Title from Yoast.
 */
function filter_animal_share_title( $title ) {
	$id = get_viewed_animal_id();
	if ( ! $id || get_post_meta( $id, '_yoast_wpseo_opengraph-title', true ) ) {
		return $title;
	}
	$name = html_entity_decode( get_the_title( $id ), ENT_QUOTES );
	return has_term( 'adopted', 'animal_status', $id ) ? "Adopted: $name" : "Meet $name";
}
add_filter( 'wpseo_opengraph_title', __NAMESPACE__ . '\filter_animal_share_title' );
