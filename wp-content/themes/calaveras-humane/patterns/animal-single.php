<?php
/**
 * Title: Animal Page
 * Slug: calaveras-humane/animal-single
 * Description: Photo, status, details, description and next steps for one dog or cat.
 * Inserter: false
 */
?>
<!-- wp:columns {"align":"wide","className":"animal-page","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|large"}}}} -->
<div class="wp-block-columns alignwide animal-page"><!-- wp:column {"className":"animal-page__photo"} -->
<div class="wp-block-column animal-page__photo"><!-- wp:post-featured-image {"style":{"border":{"radius":"1.25rem"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:chs/animal-status /-->

<!-- wp:post-title {"level":1,"fontSize":"x-large"} /-->

<!-- wp:chs/animal-details /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:chs/animal-contact /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
