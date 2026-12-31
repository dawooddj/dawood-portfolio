<?php
/**
 * Title: Design showcase
 * Slug: dawood/designs
 * Categories: dawood
 * Description: Intro and the grid of concept homepages (inc/designs.php).
 * Post Types: page
 * Inserter: false
 *
 * @package Dawood
 */

?>
<!-- wp:paragraph {"align":"wide","className":"is-style-lead"} -->
<p class="alignwide is-style-lead">Concept homepages for made-up businesses, each in a different visual style, so you can see the range of designs I build. Every one is fully responsive, light to load, and respects reduced-motion settings.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<?php echo \Dawood\Designs\grid(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in grid(). ?>
<!-- /wp:html -->

<!-- wp:paragraph {"align":"wide","className":"designs-note"} -->
<p class="alignwide designs-note">These are concept designs, not client work. Want one like this for your business? <a href="/contact/">Let's talk</a>.</p>
<!-- /wp:paragraph -->
