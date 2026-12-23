<?php
/**
 * Our Animals
 *
 * Drafted from Elementor by "chs convert-page animals", then adjusted by hand.
 * The adoption details come from the old Dog and Cat Directory pages.
 * Build it with: ddev wp --require=migration/pages.php chs build-page animals
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|x-large"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-x-large-font-size">Our Animals</h1>
<!-- /wp:heading -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size">Calaveras Humane Society Pet Adoptions</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our mission is to promote an excellent quality of life for the animals of Calaveras County.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>You'll find animals available for adoption and instructions for surrendering a pet to our care for re-homing.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Our Recent Pet Adoption pages show just some of the many pets we have placed in loving homes.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#adopt">How To Adopt</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":55871,"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2021/05/fp-dog-kitten-600x600-1.jpg' ) ); ?>" alt="A dog and a kitten together" class="wp-image-55871" style="border-radius:0.75rem"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"tertiary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-tertiary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"align":"wide","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"link-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group link-card"><!-- wp:image {"id":51452,"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"custom","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><a href="<?php echo esc_url( home_url( '/dogs/' ) ); ?>"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2021/05/floppy-ear-dog.jpg' ) ); ?>" alt="" class="wp-image-51452" style="border-radius:0.75rem;aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><a href="<?php echo esc_url( home_url( '/dogs/' ) ); ?>">Dogs</a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"link-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group link-card"><!-- wp:image {"id":34060,"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"custom","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><a href="<?php echo esc_url( home_url( '/cats/' ) ); ?>"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2019/01/fi-cat-directory-580x305.jpg' ) ); ?>" alt="" class="wp-image-34060" style="border-radius:0.75rem;aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><a href="<?php echo esc_url( home_url( '/cats/' ) ); ?>">Cats</a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"link-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group link-card"><!-- wp:image {"id":57027,"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"custom","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><a href="<?php echo esc_url( home_url( '/animals/surrender/' ) ); ?>"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2021/05/fi-surrender-2021.jpg' ) ); ?>" alt="" class="wp-image-57027" style="border-radius:0.75rem;aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><a href="<?php echo esc_url( home_url( '/animals/surrender/' ) ); ?>">Surrendering A Pet For Re-Homing</a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"link-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group link-card"><!-- wp:image {"id":33445,"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"custom","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-large has-custom-border"><a href="<?php echo esc_url( home_url( '/animal-status/adopted/' ) ); ?>"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2016/04/fi-recent-adopt-580x305.jpg' ) ); ?>" alt="" class="wp-image-33445" style="border-radius:0.75rem;aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><a href="<?php echo esc_url( home_url( '/animal-status/adopted/' ) ); ?>">Recent Pet Adoptions</a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="adopt" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|x-large"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">How To Adopt A Pet</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Most adoptable animals in our shelter can be seen in our online directories. Some are adopted extremely quickly and their photos may not be posted.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Please pay us a visit and possibly meet the pet of your dreams!</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Please note that we cannot take holds on animals over the phone or by email. You must come to our adoption center to meet and adopt our pets.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Potential adopters must be 18 or older.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">No Animals Listed?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>It's possible you won't find any animals listed. It could be there are no pets available or it could be there are so many pets, we haven't had time to enter them here!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>When in doubt, please give us a call at <a href="tel:+12097369417">(209) 736-9417</a> to check.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">Fees If Adopting From CHS</h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Pet</th><th>Fee</th></tr></thead><tbody><tr><td>Adult Dog</td><td>$165</td></tr><tr><td>Puppy</td><td>$225</td></tr><tr><td>Adult Cat</td><td>$75</td></tr><tr><td>One Kitten</td><td>$110</td></tr><tr><td>Two Kittens (same household only)</td><td>$160</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Senior citizens (65+) may adopt an animal aged 3 or older for half the regular fee.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Military veterans can adopt an adult pet for free.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>We sometimes run adoption specials.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"tertiary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-tertiary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">What Health Services Do The Pets Receive?</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|large"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">Dogs</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>All dogs and puppies are spayed/neutered, receive age-appropriate vaccinations and are microchipped and dewormed. Dogs one year and older receive a heartworm test.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Dogs and puppies come with a voucher good for a free 'well pet' exam at participating veterinary hospitals and a starter bag of the same food they’ve been eating while in our care.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">Cats</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>All cats and kittens are spayed/neutered, receive age-appropriate vaccinations, are microchipped and dewormed, and are treated for fleas.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Cats and kittens come with a voucher good for a free 'well pet' exam at participating veterinary hospitals and a free starter bag of the same food they’ve been eating while in our care.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">Where Are They Located?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Dogs are usually sheltered in our adoption center in Angels Camp. They may be at a volunteer foster home if they are very young or have a special need. Either way, we take good care of them while they're with us!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>We also list animals in foster homes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|x-large"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">Get Our Monthly E-Newsletter</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Stay in the loop.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>We will never share your email address. Ever.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:html -->
<div id="wWzKQtbWoY">
    <script type="text/javascript" src="https://default.salsalabs.org/api/widget/template/460eec21-4ab2-4a61-8b86-4a5b907c32b0/?tId=wWzKQtbWoY" ></script>
</div>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
