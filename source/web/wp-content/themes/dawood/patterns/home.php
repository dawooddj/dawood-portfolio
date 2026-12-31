<?php
/**
 * Title: Home
 * Slug: dawood/home
 * Categories: dawood
 * Description: Bento intro, selected work, services, experience, latest posts and a call to action.
 * Post Types: page
 * Inserter: true
 *
 * The Home page contains only a reference to this pattern, so it stays in sync with the
 * theme until someone edits it in the editor (the editor then copies the blocks in).
 *
 * @package Dawood
 */

$ill = esc_url( get_theme_file_uri( 'assets/illustrations' ) );
?>
<!-- wp:group {"align":"wide","className":"bento","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide bento"><!-- wp:group {"className":"grid","layout":{"type":"default"}} -->
<div class="wp-block-group grid"><!-- wp:group {"className":"is-style-tile intro","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile intro"><!-- wp:paragraph {"className":"is-style-sticker"} -->
<p class="is-style-sticker">Open to new roles &amp; projects</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><span class="name">Dawood Mehmood</span> I build websites that are <mark class="mark">fast</mark>, accessible and pixel-perfect.</h1>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead">I'm Dawood Mehmood, an AI-powered full-stack web developer in Lahore. I build custom WordPress, Elementor and Shopify sites with eye-catching, pixel-perfect design, plus full web and desktop apps, all vibe-coded with Claude Code to ship faster.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|24"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--24)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/work/">See my work</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/about/">About &amp; CV</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {"width":"120px","height":"120px","sizeSlug":"full","className":"deco"} -->
<figure class="wp-block-image size-full is-resized deco"><img src="<?php echo $ill; ?>/star.svg" alt="" width="120" height="120" style="width:120px;height:120px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile avatar","backgroundColor":"mint","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile avatar has-mint-background-color has-background"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/photos/avatar.webp' ) ); ?>" alt="Cartoon portrait of Dawood Mehmood in a blue hoodie" width="800" height="800"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"caption"} -->
<p class="caption">Dawood Mehmood · Lahore, PK</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile now","backgroundColor":"accent","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile now has-accent-background-color has-background"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Right now</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"role"} -->
<p class="role">Freelance AI-Powered Full-Stack Developer</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Taking on WordPress, Shopify and custom web app projects for clients worldwide, working remotely.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile years","backgroundColor":"sun","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile years has-sun-background-color has-background"><!-- wp:paragraph {"className":"number"} -->
<p class="number">4+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>years building production websites</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile sites","backgroundColor":"coral","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile sites has-coral-background-color has-background"><!-- wp:paragraph {"className":"number"} -->
<p class="number">150+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>websites shipped for agencies and their clients</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile stack","backgroundColor":"lilac","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile stack has-lilac-background-color has-background"><!-- wp:heading {"className":"is-style-eyebrow"} -->
<h2 class="wp-block-heading is-style-eyebrow">Daily toolkit</h2>
<!-- /wp:heading -->

<!-- wp:dawood/tech-stack {"name":"dawood/tech-stack","data":{"items":["wordpress","elementor","woocommerce","shopify","php","javascript","sass","tailwindcss","react","figma","git","claude"],"_items":"field_dawood_tech_stack_items","variant":"grid","_variant":"field_dawood_tech_stack_variant","label":"Tools I use daily","_label":"field_dawood_tech_stack_label"},"mode":"preview"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile world","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile world"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Lahore → worldwide</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Clients in the US, UK, Canada and the Middle East. Used to working across time zones.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"width":"88px","height":"88px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/globe.svg" alt="" width="88" height="88" style="width:88px;height:88px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile craft","backgroundColor":"lime","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile craft has-lime-background-color has-background"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">This site is hand-built</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A custom WordPress block theme with no page builder, scoring 100 for accessibility in Lighthouse.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"width":"40px","height":"56px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/bolt.svg" alt="" width="40" height="56" style="width:40px;height:56px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section statement","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section statement"><!-- wp:paragraph {"className":"fx-words"} -->
<p class="fx-words">Custom WordPress, Elementor and Shopify sites, built <mark class="mark">pixel-perfect</mark> from Figma. Then the quiet work after launch: speed, security, updates, and bringing hacked sites back to life.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section fx-hscroll","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section fx-hscroll"><!-- wp:group {"className":"section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Selected work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Recent projects</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/work/">All projects</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":2,"query":{"perPage":6,"pages":0,"offset":0,"postType":"project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"js-animate anim-batch anim-children","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<!-- wp:post-featured-image {"aspectRatio":"16/10","sizeSlug":"medium_large"} /-->

<!-- wp:post-terms {"term":"platform"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":18} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section project-index","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section project-index"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Index</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">More sites I've built</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":4,"query":{"perPage":8,"pages":0,"offset":6,"postType":"project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"fx-index js-animate anim-batch anim-children"} -->
<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-terms {"term":"platform"} /-->

<!-- wp:post-featured-image {"sizeSlug":"medium_large"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">What I do</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Six things I'm hired for</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"services is-six js-animate anim-batch anim-children","layout":{"type":"default"}} -->
<div class="wp-block-group services is-six js-animate anim-batch anim-children"><!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"42px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/code-window.svg" alt="" width="56" height="42" style="width:56px;height:42px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">WordPress &amp; Elementor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Custom WordPress themes with ACF and Gutenberg blocks, and Elementor Pro sites with Theme Builder templates. WPBakery and Divi too.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"48px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/cart.svg" alt="" width="56" height="48" style="width:56px;height:48px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Shopify, WooCommerce &amp; other CMS</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Shopify and WooCommerce stores, HubSpot landing pages, and Webflow and Squarespace sites, built from Figma and easy for clients to run.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"42px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/layout.svg" alt="" width="56" height="42" style="width:56px;height:42px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Front end &amp; UI</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Figma designs turned into pixel-perfect, responsive UI in hand-written HTML, CSS and JavaScript, with Tailwind, Bootstrap or Material UI, or in React and Next.js.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"40px","height":"56px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/bolt.svg" alt="" width="40" height="56" style="width:40px;height:56px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Speed &amp; Core Web Vitals</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Audits and fixes for LCP, INP and CLS: lighter themes, smarter loading, caching and image pipelines.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"48px","height":"56px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/shield.svg" alt="" width="48" height="56" style="width:48px;height:56px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Security &amp; recovery</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hacked-site recovery, malware removal and security checks, plus backups, hosting, DNS, SSL and safe migrations. <a href="/site-rescue/">More on site rescue</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:image {"width":"56px","height":"48px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $ill; ?>/ai-chat.svg" alt="" width="56" height="48" style="width:56px;height:48px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">AI-assisted delivery</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I vibe-code every CMS build and Next.js front end with Claude Code, OpenAI Codex and Google Antigravity, then test and check every change myself before it ships.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"skills-band fx-marquee","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull skills-band fx-marquee"><!-- wp:heading {"className":"screen-reader-text"} -->
<h2 class="wp-block-heading screen-reader-text">Skills</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"marquee-row"} -->
<ul class="wp-block-list marquee-row"><!-- wp:list-item -->
<li>WordPress</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Custom themes</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Gutenberg blocks</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>ACF</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Elementor Pro</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>WooCommerce</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Shopify</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>HubSpot CMS</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Webflow</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Squarespace</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:list {"className":"marquee-row"} -->
<ul class="wp-block-list marquee-row"><!-- wp:list-item -->
<li>Figma to code</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>HTML</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>CSS &amp; Sass</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>JavaScript</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Tailwind CSS</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>React</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Git</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Core Web Vitals</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Malware removal</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Hosting &amp; DNS</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Experience</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Where I've worked</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/about/#experience">Full experience</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:dawood/experience {"name":"dawood/experience","data":{"limit":"0","_limit":"field_dawood_experience_block_limit","show_details":"0","_show_details":"field_dawood_experience_block_show_details"},"mode":"preview"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Writing</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">From the blog</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/blog/">All posts</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"js-animate anim-batch anim-children","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<!-- wp:post-featured-image {"aspectRatio":"16/10","sizeSlug":"medium_large"} /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide section"><!-- wp:group {"className":"is-style-tile cta-tile","backgroundColor":"accent","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile cta-tile has-accent-background-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading">Have a project, or a role to fill?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead">Tell me what you're building. Remote contracts, agency partnerships and full-time roles are all welcome.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Start a conversation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:image {"width":"120px","height":"120px","sizeSlug":"full","className":"deco"} -->
<figure class="wp-block-image size-full is-resized deco"><img src="<?php echo $ill; ?>/star.svg" alt="" width="120" height="120" style="width:120px;height:120px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
