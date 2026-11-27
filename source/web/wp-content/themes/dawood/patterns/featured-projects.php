<?php
/**
 * Title: Featured projects
 * Slug: dawood/featured-projects
 * Categories: dawood
 * Description: Heading plus a grid of the six most recent projects.
 * Inserter: true
 *
 * @package Dawood
 */

?>
<!-- wp:group {"align":"wide","className":"featured-projects","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide featured-projects"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Selected work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Recent projects</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":2,"query":{"perPage":6,"pages":0,"offset":0,"postType":"project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"js-animate anim-batch anim-children","layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
<!-- wp:post-featured-image {"aspectRatio":"16/10","sizeSlug":"medium_large"} /-->

<!-- wp:post-terms {"term":"platform","className":"is-style-eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Add projects under Projects in the dashboard.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/work/">View all work</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
