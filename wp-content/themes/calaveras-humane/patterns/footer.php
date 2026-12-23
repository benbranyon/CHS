<?php
/**
 * Title: Site Footer
 * Slug: calaveras-humane/footer
 * Description: Contact details, hours, ways to help and awards.
 * Categories: footer
 * Block Types: core/template-part/footer
 */

$uploads = wp_get_upload_dir()['baseurl'];
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"chs-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0px"},"blockGap":"var:preset|spacing|large"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|orange-light"}}}}},"backgroundColor":"primary-alt-accent","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull chs-footer has-base-color has-primary-alt-accent-background-color has-text-color has-background has-link-color" style="margin-top:0px;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--large);padding-left:var(--wp--preset--spacing--medium)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|large","left":"var:preset|spacing|large"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:site-logo {"width":150,"shouldSyncIcon":false} /-->

<!-- wp:social-links {"iconColor":"primary-alt-accent","iconColorValue":"#0F3B40","iconBackgroundColor":"base","iconBackgroundColorValue":"#ffffff"} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"https://www.facebook.com/CalaverasHumaneSociety/","service":"facebook"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/calaverashumanesociety/","service":"instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size">Visit us</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size">Office and shelter<br>1209 Highway 49<br>Angels Camp, CA 95222</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size">Wednesday to Saturday<br>10am to 4pm</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size">Contact</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size"><a href="tel:+12097369417">(209) 736-9417</a><br><a href="mailto:chs@calaverashumane.org">chs@calaverashumane.org</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size">Mailing address<br>PO Box 528<br>Altaville, CA 95221-0528</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size">Help the animals</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size"><a href="<?php echo esc_url( home_url( '/help-the-animals/make-a-donation/' ) ); ?>">Donate</a><br><a href="<?php echo esc_url( home_url( '/volunteer-to-help/' ) ); ?>">Volunteer</a><br><a href="https://www.amazon.com/gp/registry/wishlist/22ULFQ8ITMKE8">Amazon wish list</a><br><a href="https://www.chewy.com/g/calaveras-humane-society_b94988378#wish-list">Chewy wish list</a><br><a href="<?php echo esc_url( home_url( '/where-why/#newsletter' ) ); ?>">Newsletter</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:image {"width":"230px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="http://www.ledger.news/"><img src="<?php echo esc_url( $uploads . '/2024/10/best-nonprofit-ledger-dispatch-3-years.png' ); ?>" alt="Best Nonprofit, Best of Calaveras 2020, 2023 and 2024, Ledger Dispatch" style="width:230px"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"width":"84px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="https://calaveras.org/"><img src="<?php echo esc_url( $uploads . '/2021/05/chamber-nonprofit-of-the-year-new2.png' ); ?>" alt="Nonprofit of the Year, Calaveras Chamber of Commerce" style="width:84px"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"},"border":{"top":{"color":"var:preset|color|border-dark","width":"1px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--border-dark);border-top-width:1px;padding-top:var(--wp--preset--spacing--medium)"><!-- wp:paragraph {"textColor":"main-accent","fontSize":"x-small"} -->
<p class="has-main-accent-color has-text-color has-x-small-font-size">Calaveras Humane Society is a 501(c)(3) organization (Tax ID # 94-2581703). All donations are tax deductible to the fullest extent allowed by law.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"main-accent","fontSize":"x-small"} -->
<p class="has-main-accent-color has-text-color has-x-small-font-size">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Calaveras Humane Society &middot; <a href="<?php echo esc_url( home_url( '/calaveras-humane-society-site-map/' ) ); ?>">Site map</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
