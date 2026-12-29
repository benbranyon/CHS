<?php
/**
 * Blocks that show a dog or cat's status and details.
 *
 * They're PHP only: WordPress adds them to the editor by itself because of
 * the autoRegister flag. Styles are in the theme, in assets/css/chs-*.css.
 *
 * @package CalaverasHumaneSite
 */

namespace CalaverasHumaneSite;

defined( 'ABSPATH' ) || exit;

/**
 * Register the blocks.
 */
function register_animal_blocks() {
	$blocks = array(
		'animal-status'  => array( 'Animal Status', 'Available, Pending or Adopted.', 'tag' ),
		'animal-summary' => array( 'Animal Summary', 'One line with age and breed, for cards.', 'editor-alignleft' ),
		'animal-details' => array( 'Animal Details', 'Breed, age, sex and other details. Blank ones are left out.', 'list-view' ),
		'animal-photos'  => array( 'Animal Photos', 'Extra photos from the write-up. Add the class "without-photos" to the Content block so they only show once.', 'format-gallery' ),
		'animal-contact' => array( 'Animal Contact', 'How to meet this animal, or where to find others once it has been adopted.', 'phone' ),
	);
	foreach ( $blocks as $name => list( $title, $description, $icon ) ) {
		register_block_type(
			"chs/$name",
			array(
				'api_version'     => 3,
				'title'           => $title,
				'description'     => $description,
				'icon'            => $icon,
				'category'        => 'theme',
				'uses_context'    => array( 'postId' ),
				'supports'        => array(
					'autoRegister' => true,
					'html'         => false,
				),
				'render_callback' => __NAMESPACE__ . '\render_' . str_replace( '-', '_', $name ),
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\register_animal_blocks' );

/**
 * The dog or cat a block should show, or 0 if there isn't one.
 *
 * @param \WP_Block $block Block instance.
 */
function get_block_animal_id( $block ) {
	$id = (int) ( $block->context['postId'] ?? get_the_ID() );
	return in_array( get_post_type( $id ), ANIMAL_POST_TYPES, true ) ? $id : 0;
}

/**
 * Whether to show sample text, because a template is being edited.
 */
function is_block_preview() {
	return defined( 'REST_REQUEST' ) && REST_REQUEST;
}

/**
 * Render the status label.
 */
function render_animal_status( $attributes, $content, $block ) {
	$id    = get_block_animal_id( $block );
	$terms = $id ? get_the_terms( $id, 'animal_status' ) : array();
	$term  = $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
	if ( ! $term && ! is_block_preview() ) {
		return '';
	}
	return sprintf(
		'<p %s>%s</p>',
		get_block_wrapper_attributes( array( 'class' => 'is-' . sanitize_html_class( $term->slug ?? 'available' ) ) ),
		esc_html( $term->name ?? 'Available' )
	);
}

/**
 * Render the one-line summary.
 */
function render_animal_summary( $attributes, $content, $block ) {
	$id    = get_block_animal_id( $block );
	$parts = $id ? array( get_animal_age( $id ), get_animal_field( 'breed', $id ) ) : array();
	if ( ! $id && is_block_preview() ) {
		$parts = array( 'Adult', 'Labrador mix' );
	}
	$parts = array_filter( $parts );
	if ( ! $parts ) {
		return '';
	}
	return sprintf( '<p %s>%s</p>', get_block_wrapper_attributes(), esc_html( implode( ' · ', $parts ) ) );
}

/**
 * Render the list of details.
 */
function render_animal_details( $attributes, $content, $block ) {
	$id             = get_block_animal_id( $block );
	$considerations = array();

	if ( $id ) {
		$details        = array(
			'Breed'   => get_animal_field( 'breed', $id ),
			'Age'     => get_animal_age( $id ),
			'Born'    => get_animal_field( 'birth_date', $id ),
			'Sex'     => get_animal_field( 'sex', $id ),
			'Coat'    => get_animal_field( 'coat', $id ),
			'Color'   => get_animal_field( 'color', $id ),
			'Adopted' => has_term( 'adopted', 'animal_status', $id ) ? get_animal_field( 'adoption_date', $id ) : '',
		);
		$considerations = array_filter( (array) get_animal_field( 'special_considerations', $id ) );
	} elseif ( is_block_preview() ) {
		$details        = array(
			'Breed' => 'Labrador mix',
			'Age'   => 'Adult',
			'Sex'   => 'Female',
		);
		$considerations = array( 'Best with no cats' );
	} else {
		return '';
	}

	$rows = '';
	foreach ( array_filter( $details ) as $label => $value ) {
		$rows .= sprintf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( $label ), esc_html( $value ) );
	}
	$html = $rows ? "<dl>$rows</dl>" : '';
	if ( $considerations ) {
		$html .= '<h2>Good to know</h2><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $considerations ) ) . '</li></ul>';
	}
	return $html ? sprintf( '<div %s>%s</div>', get_block_wrapper_attributes(), $html ) : '';
}

/**
 * Render the box that says what to do next.
 */
function render_animal_contact( $attributes, $content, $block ) {
	$id = get_block_animal_id( $block );
	if ( ! $id && ! is_block_preview() ) {
		return '';
	}

	if ( ! $id || has_term( 'available', 'animal_status', $id ) ) {
		$name    = $id ? get_the_title( $id ) : 'Buddy';
		$class   = 'is-available';
		$heading = "Want to meet $name?";
		// Animals in foster homes aren't at the adoption center.
		$text    = $id && get_animal_field( 'in_foster', $id )
			? "Give us a call to ask about $name."
			: "Give us a call to ask about $name, or visit our adoption center in Angels Camp.";
		$buttons = array(
			array( 'tel:+12097369417', 'Call (209) 736-9417', ' has-orange-dark-background-color has-background' ),
			array( home_url( '/animals/#adopt' ), 'How To Adopt', ' is-outline' ),
		);
		$share   = get_share_row( $id, $name );
	} else {
		$class   = 'is-unavailable';
		$heading = 'Looking for a new friend?';
		$text    = 'See the animals who still need a home.';
		$buttons = array(
			array( home_url( '/dogs/' ), 'See the Dogs', '' ),
			array( home_url( '/cats/' ), 'See the Cats', '' ),
		);
		$share   = '';
	}

	$links = '';
	foreach ( $buttons as list( $url, $label, $button_class ) ) {
		$links .= sprintf( '<a class="wp-element-button%s" href="%s">%s</a>', esc_attr( $button_class ), esc_url( $url ), esc_html( $label ) );
	}
	return sprintf(
		'<div %s><h2>%s</h2><p>%s</p><div class="wp-block-chs-animal-contact__buttons">%s</div>%s</div>',
		get_block_wrapper_attributes( array( 'class' => $class ) ),
		wp_kses_post( $heading ),
		wp_kses_post( $text ),
		$links,
		$share
	);
}

/**
 * The share links for an available animal.
 *
 * Copy and Share need JavaScript, so assets/animal-contact.js reveals them.
 *
 * @param int    $id   Post ID, or 0 for sample content.
 * @param string $name Animal's name.
 */
function get_share_row( $id, $name ) {
	$url = $id ? get_permalink( $id ) : home_url( '/' );
	wp_enqueue_script(
		'chs-animal-contact',
		plugins_url( 'assets/animal-contact.js', DIR . '/calaveras-humane-site.php' ),
		array(),
		(string) filemtime( DIR . '/assets/animal-contact.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	return sprintf(
		'<div class="wp-block-chs-animal-contact__share" data-url="%1$s" data-title="%2$s">
			<h3>%3$s</h3>
			<a href="%4$s" target="_blank" rel="noopener">Facebook<span class="screen-reader-text"> (opens in a new tab)</span></a>
			<button type="button" data-share="copy" hidden>Copy link</button>
			<button type="button" data-share="native" hidden>Share</button>
			<span role="status" class="screen-reader-text"></span>
		</div>',
		esc_url( $url ),
		esc_attr( wp_strip_all_tags( "Meet $name at Calaveras Humane Society" ) ),
		wp_kses_post( "Help $name find a home" ),
		esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) )
	);
}

/**
 * Whether a parsed block is a photo or a gallery.
 *
 * @param array $block Parsed block.
 */
function is_photo_block( $block ) {
	return in_array( $block['blockName'], array( 'core/gallery', 'core/image' ), true );
}

/**
 * Render the photos and galleries from the animal's write-up.
 */
function render_animal_photos( $attributes, $content, $block ) {
	$id = get_block_animal_id( $block );
	if ( ! $id || post_password_required( $id ) ) {
		return '';
	}
	$photos = array_filter( parse_blocks( get_post_field( 'post_content', $id ) ), __NAMESPACE__ . '\is_photo_block' );
	$html   = implode( '', array_map( 'render_block', $photos ) );
	return $html ? sprintf( '<div %s>%s</div>', get_block_wrapper_attributes(), $html ) : '';
}

/**
 * Take photos and galleries out of a write-up.
 *
 * @param string $content Post content, before blocks are rendered.
 */
function remove_photo_blocks( $content ) {
	return serialize_blocks(
		array_filter(
			parse_blocks( $content ),
			function ( $block ) {
				return ! is_photo_block( $block );
			}
		)
	);
}

/**
 * Leave photos out of Content blocks with the class "without-photos".
 *
 * @param string|null $html  Early output, unused.
 * @param array       $block Parsed block.
 */
function before_content_without_photos( $html, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	if ( 'core/post-content' === $block['blockName'] && in_array( 'without-photos', $classes, true ) ) {
		add_filter( 'the_content', __NAMESPACE__ . '\remove_photo_blocks', 1 );
	}
	return $html;
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\before_content_without_photos', 10, 2 );

/**
 * Stop leaving photos out once the Content block is done.
 *
 * @param string $html Block HTML.
 */
function after_content_without_photos( $html ) {
	remove_filter( 'the_content', __NAMESPACE__ . '\remove_photo_blocks', 1 );
	return $html;
}
add_filter( 'render_block_core/post-content', __NAMESPACE__ . '\after_content_without_photos' );

/**
 * Read an ACF field, or return '' if ACF is off.
 *
 * @param string $name Field name.
 * @param int    $id   Post ID.
 */
function get_animal_field( $name, $id ) {
	return function_exists( 'get_field' ) ? get_field( $name, $id ) : '';
}

/**
 * Age group as visitors should see it: Puppy or Kitten instead of Baby.
 *
 * @param int $id Post ID.
 */
function get_animal_age( $id ) {
	if ( 'baby' === get_post_meta( $id, 'age_group', true ) ) {
		return 'dog' === get_post_type( $id ) ? 'Puppy' : 'Kitten';
	}
	return get_animal_field( 'age_group', $id );
}
