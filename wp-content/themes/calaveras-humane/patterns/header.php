<?php
/**
 * Title: Site Header
 * Slug: calaveras-humane/header
 * Description: Logo, main menu, search and donate button.
 * Categories: header
 * Block Types: core/template-part/header
 */

// Menu names with links under them only open the menu, so each menu starts with
// a link to its main page.
$menu = array(
	array(
		'Animals',
		'/animals/',
		array(
			'All Animals'                   => '/animals/',
			'Dogs'                          => '/dogs/',
			'Cats'                          => '/cats/',
			'Surrender a Pet for Re-Homing' => '/animals/surrender/',
			'Recent Adoptions'              => '/animal-status/adopted/',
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
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"chs-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0px"}},"border":{"bottom":{"color":"var:preset|color|border-light","width":"1px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull chs-header has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border-light);border-bottom-width:1px;margin-top:0px;padding-top:var(--wp--preset--spacing--small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--small);padding-left:var(--wp--preset--spacing--medium)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:site-logo {"width":104,"shouldSyncIcon":false} /-->

<!-- wp:group {"className":"chs-header__actions","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group chs-header__actions">
<!-- wp:navigation {"openSubmenusOnClick":true,"ariaLabel":"Main menu","fontSize":"x-small","style":{"spacing":{"blockGap":"1.4rem"}},"layout":{"type":"flex","justifyContent":"right"}} -->
<?php foreach ( $menu as list( $label, $path, $children ) ) : ?>
<?php if ( $children ) : ?>
<!-- wp:navigation-submenu <?php echo $link( $label, $path ); ?> -->
<?php foreach ( $children as $child_label => $child_path ) : ?>
<!-- wp:navigation-link <?php echo $link( $child_label, $child_path ); ?> /-->
<?php endforeach; ?>
<!-- /wp:navigation-submenu -->
<?php else : ?>
<!-- wp:navigation-link <?php echo $link( $label, $path ); ?> /-->
<?php endif; ?>
<?php endforeach; ?>
<!-- /wp:navigation -->

<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search","buttonText":"Search","buttonPosition":"button-only","buttonUseIcon":true,"className":"chs-header__search"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"orange-dark","textColor":"base","fontSize":"x-small"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-orange-dark-background-color has-text-color has-background has-x-small-font-size has-custom-font-size wp-element-button" href="<?php echo esc_url( home_url( '/help-the-animals/make-a-donation/' ) ); ?>">Donate</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
