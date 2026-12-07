<?php
/**
 * Title: Site rescue
 * Slug: dawood/site-rescue
 * Categories: dawood
 * Description: Service page for hacked, broken and slow WordPress sites: signs, what I fix, steps, what you get, FAQ and a call to action.
 * Post Types: page
 * Inserter: true
 *
 * The page title (page.html) is the <h1>. The buttons link to the contact form with
 * the "A slow or hacked website" subject already chosen (?your-subject=…, CF7 default:get).
 *
 * @package Dawood
 */

$ill     = esc_url( get_theme_file_uri( 'assets/illustrations' ) );
$contact = esc_url( '/contact/?your-subject=' . rawurlencode( 'A slow or hacked website' ) );
?>
<!-- wp:columns {"align":"wide","className":"rescue-intro"} -->
<div class="wp-block-columns alignwide rescue-intro"><!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead">Hacked, broken or painfully slow WordPress site? I find the real cause, fix it properly and lock the site down so it doesn't happen again.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>I've cleaned up hacked sites, brought back sites stuck on a white screen and made slow sites fast for agencies and businesses in the US, UK, Canada and the Middle East. WordPress, Elementor and WooCommerce are my daily work.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo $contact; ?>">Get help with my site</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/work/">See my work</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-tile signs","backgroundColor":"accent","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile signs has-accent-background-color has-background"><!-- wp:heading {"className":"is-style-eyebrow"} -->
<h2 class="wp-block-heading is-style-eyebrow">Sound familiar?</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-squares"} -->
<ul class="wp-block-list is-style-squares"><!-- wp:list-item -->
<li>Google shows "This site may be hacked" or a red warning page</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Visitors get sent to spam or scam sites</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>A white screen or "There has been a critical error"</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>You're locked out of wp-admin, or see admin users you didn't add</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>The site broke after an update</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Pages take ages to load and PageSpeed is in the red</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:image {"width":"96px","height":"112px","sizeSlug":"full","className":"deco"} -->
<figure class="wp-block-image size-full is-resized deco"><img src="<?php echo $ill; ?>/shield.svg" alt="" width="96" height="112" style="width:96px;height:112px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">What I fix</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Common rescues</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"services is-six js-animate anim-batch anim-children","layout":{"type":"default"}} -->
<div class="wp-block-group services is-six js-animate anim-batch anim-children"><!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"48px","height":"56px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/shield.svg" alt="" width="48" height="56" style="width:48px;height:56px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hacked sites &amp; malware</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Malware, spam redirects, injected links and fake admin users removed from files and the database, then the way in is closed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"42px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/code-window.svg" alt="" width="56" height="42" style="width:56px;height:42px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">White screen &amp; critical errors</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>PHP errors, memory limits and broken themes traced in the logs and fixed, so the site loads again.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"42px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/layout.svg" alt="" width="56" height="42" style="width:56px;height:42px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Broken after an update</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Plugin, theme and Elementor conflicts found and fixed, and layouts that fell apart put back together.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"40px","height":"56px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/bolt.svg" alt="" width="40" height="56" style="width:40px;height:56px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Slow sites</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Core Web Vitals fixes: heavy plugins and images, caching, fonts and scripts, so pages load fast on phones too.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"56px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/globe.svg" alt="" width="56" height="56" style="width:56px;height:56px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hosting, DNS &amp; SSL</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Domain and DNS mix-ups, SSL and "not secure" warnings, and safe moves to better hosting.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"48px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/cart.svg" alt="" width="56" height="48" style="width:56px;height:48px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">WooCommerce &amp; forms</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Checkout errors, emails that never arrive and contact forms that stopped sending.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">How it works</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Four steps, no surprises</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:list {"ordered":true,"className":"steps js-animate anim-batch anim-children"} -->
<ol class="wp-block-list steps js-animate anim-batch anim-children"><!-- wp:list-item -->
<li><strong>Tell me what's wrong.</strong> Send the site address and what you're seeing. Screenshots help.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>I check the site.</strong> I find the cause and tell you what the fix involves before I start.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>I fix and harden it.</strong> Backup first, then the clean-up or fix, then updates and security settings.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>You get a short report.</strong> What was wrong, what I changed and how to keep the site safe.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"section rescue-details"} -->
<div class="wp-block-columns alignwide section rescue-details"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading">What you get</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-squares"} -->
<ul class="wp-block-list is-style-squares"><!-- wp:list-item -->
<li>A full backup before anything is changed</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Malware and spam removed from files and the database</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>WordPress, theme and plugins updated, unused ones removed</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Unknown admin users removed, passwords and security keys changed</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Security hardening and a backup plan going forward</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Help asking Google to remove a "hacked" warning</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>A plain-English report of what was done</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"faq","layout":{"type":"default"}} -->
<div class="wp-block-group faq"><!-- wp:details -->
<details class="wp-block-details"><summary>Will I lose my content?</summary><!-- wp:paragraph -->
<p>No. I take a full backup of files and the database before I touch anything, and I clean the site, not wipe it.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What access do you need?</summary><!-- wp:paragraph -->
<p>Usually a WordPress admin account and hosting access (cPanel, hPanel or SFTP). Create a separate login for me, then delete it when we're done.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can you remove Google's "This site may be hacked" warning?</summary><!-- wp:paragraph -->
<p>Once the site is clean, I help you request a review in Google Search Console. Google removes the warning after its review.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Do you work with Elementor and WooCommerce?</summary><!-- wp:paragraph -->
<p>Yes, every day, along with custom themes, ACF and most popular plugins. I also help with Shopify and HubSpot sites.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How long does it take?</summary><!-- wp:paragraph -->
<p>It depends on the problem. After the first check I tell you what's wrong and how long the fix will take, before any work starts.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"is-style-tile cta-tile","backgroundColor":"accent","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile cta-tile has-accent-background-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading">Site down or hacked right now?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead">Tell me what's happening and send the site address. I'll reply with what I see and the next steps.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo $contact; ?>">Tell me what's happening</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:image {"width":"120px","height":"120px","sizeSlug":"full","className":"deco"} -->
<figure class="wp-block-image size-full is-resized deco"><img src="<?php echo $ill; ?>/star.svg" alt="" width="120" height="120" style="width:120px;height:120px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
