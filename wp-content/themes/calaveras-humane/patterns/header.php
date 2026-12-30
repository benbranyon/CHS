<?php
/**
 * Title: Site Header
 * Slug: calaveras-humane/header
 * Description: Logo, main menu, search and donate button.
 * Categories: header
 * Block Types: core/template-part/header
 */

// The links are edited in Appearance > Editor > Navigation > Main Menu. The site
// plugin's inc/main-menu.php sets up that menu.
$menu_id    = \CalaverasHumaneSite\get_main_menu_id();
$navigation = array(
	'openSubmenusOnClick' => true,
	'ariaLabel'           => 'Main menu',
	'fontSize'            => 'x-small',
	'style'               => array( 'spacing' => array( 'blockGap' => '1.4rem' ) ),
	'layout'              => array(
		'type'           => 'flex',
		'justifyContent' => 'right',
	),
);
if ( $menu_id ) {
	$navigation['ref'] = $menu_id;
}
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"chs-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0px"}},"border":{"bottom":{"color":"var:preset|color|border-light","width":"1px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull chs-header has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border-light);border-bottom-width:1px;margin-top:0px;padding-top:var(--wp--preset--spacing--small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--small);padding-left:var(--wp--preset--spacing--medium)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:site-logo {"width":104,"shouldSyncIcon":false} /-->

<!-- wp:group {"className":"chs-header__actions","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group chs-header__actions">
<!-- wp:navigation <?php echo wp_json_encode( $navigation, JSON_UNESCAPED_SLASHES ); ?> -->
<?php
if ( ! $menu_id ) {
	echo \CalaverasHumaneSite\get_default_main_menu();
}
?>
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
