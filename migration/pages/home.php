<?php
/**
 * The homepage, laid out by hand with the text from the old one.
 *
 * Build it with: ddev wp --require=migration/pages.php chs build-page home
 */

$brian     = get_post_thumbnail_id( get_page_by_path( 'brian', OBJECT, 'dog' ) );
$donate    = 54616;
$volunteer = 54913;
$news      = get_category_by_slug( 'news-events' )->term_id;
$card      = str_replace( '"level":2', '"level":3', trim( WP_Block_Patterns_Registry::get_instance()->get_registered( 'calaveras-humane/animal-card' )['content'] ) );
?>
<!-- wp:media-text {"align":"full","mediaPosition":"right","mediaId":<?php echo (int) $brian; ?>,"mediaType":"image","mediaWidth":52,"imageFill":true,"focalPoint":{"x":0.5,"y":0.2},"className":"chs-hero","backgroundColor":"primary-alt-accent","textColor":"base"} -->
<div class="wp-block-media-text alignfull has-media-on-the-right is-stacked-on-mobile is-image-fill-element chs-hero has-base-color has-primary-alt-accent-background-color has-text-color has-background" style="grid-template-columns:auto 52%"><div class="wp-block-media-text__content"><!-- wp:heading {"level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-x-large-font-size">Calaveras Humane Society <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-main-accent-color">in Calaveras County, California</mark></h1>
<!-- /wp:heading -->

<!-- wp:heading {"className":"chs-label","textColor":"orange-light","fontSize":"x-small"} -->
<h2 class="wp-block-heading chs-label has-orange-light-color has-text-color has-x-small-font-size">Our Mission</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Here at CHS, our goal is to promote an excellent quality of life for the companion animals of our region.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Our Animal Adoption Center in Angels Camp, California opened in 2019. We hope you'll stop by and pay us a visit, even if you're not planning to adopt a new animal companion. We have lots for you to see!</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"orange-dark"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-orange-dark-background-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/animals/' ) ); ?>">Find Out About Adoptions</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( wp_get_attachment_image_url( $brian, 'full' ) ); ?>" alt="Brian, a tan and white Chihuahua mix" class="wp-image-<?php echo (int) $brian; ?> size-full" style="object-position:50% 20%"/></figure></div>
<!-- /wp:media-text -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"740px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">So Adoptable</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We care for animals at our shelter in Angels Camp and in volunteer foster homes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"dog","order":"desc","orderBy":"date","inherit":false,"chsAvailableAnimals":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<?php echo $card; ?>

<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>No animals are listed right now. New animals arrive often, so please check back soon.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/dogs/' ) ); ?>">See the Dogs</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/cats/' ) ); ?>">See the Cats</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"tertiary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-tertiary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"740px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">CHS News</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Caring for pets, arranging food drives, sharing pictures of puppies and kittens - there's never a dull moment around here.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"taxQuery":{"include":{"category":[<?php echo (int) $news; ?>]}}},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:group {"className":"chs-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group chs-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1"} /-->

<!-- wp:post-date {"textColor":"secondary","fontSize":"x-small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/news-events/' ) ); ?>">More News</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|large"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"className":"chs-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","right":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}},"border":{"radius":"1.25rem"}},"backgroundColor":"primary-accent"} -->
<div class="wp-block-column chs-panel has-primary-accent-background-color has-background" style="border-radius:1.25rem;padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:image {"id":<?php echo (int) $donate; ?>,"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( wp_get_attachment_image_url( $donate, 'large' ) ); ?>" alt="Dog lying down with paper money at its paws" class="wp-image-<?php echo (int) $donate; ?>" style="border-radius:0.75rem"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size">Many Ways To Contribute</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are a local, non-profit organization. Donations from our community keep CHS running.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/help-the-animals/' ) ); ?>">Find Out About Donating</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"chs-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","right":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}},"border":{"radius":"1.25rem"}},"backgroundColor":"primary-accent"} -->
<div class="wp-block-column chs-panel has-primary-accent-background-color has-background" style="border-radius:1.25rem;padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:image {"id":<?php echo (int) $volunteer; ?>,"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( wp_get_attachment_image_url( $volunteer, 'large' ) ); ?>" alt="Person kneeling and shaking hands with a dog" class="wp-image-<?php echo (int) $volunteer; ?>" style="border-radius:0.75rem"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size">Volunteers Are Invaluable</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Foster home families, folks who help at our shelter, store, and office - CHS works thanks to their efforts.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/volunteer-to-help/' ) ); ?>">Find Out About Volunteering</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
