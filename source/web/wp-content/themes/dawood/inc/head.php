<?php
/**
 * <head> output and front-end weight: favicon, font preload, theme colour, and removing
 * what the site doesn't use. SEO meta (title, description, Open Graph, schema, sitemap)
 * is Yoast SEO's job; this file doesn't duplicate it.
 *
 * @package Dawood
 */

namespace Dawood\Head;

defined( 'ABSPATH' ) || exit;

/**
 * Favicons: the vector mark, plus a PNG for iOS. A Site Icon set in the
 * dashboard takes over, as WordPress then prints its own tags.
 */
add_action(
	'wp_head',
	static function (): void {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/brand/favicon.svg' ) ) );
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/brand/apple-touch-icon.png' ) ) );
		}
		echo '<meta name="theme-color" content="#fffbf2">' . "\n";
	},
	2
);

/**
 * Preload the heading and body fonts: the H1 is usually the largest element in the first view
 * (LCP), so its font shouldn't wait for the CSS to be parsed.
 */
add_action(
	'wp_head',
	static function (): void {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/bricolage-grotesque-wght.woff2' ) )
		);
	},
	1
);

// Emoji detection script and styles: browsers render emoji natively.
add_action(
	'init',
	static function (): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	}
);
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/**
 * Contact Form 7: load its CSS and JS only on pages that contain a form.
 * Its own CSS isn't needed either way; the form is styled in core/_forms.scss.
 */
add_filter( 'wpcf7_load_css', '__return_false' );
add_filter(
	'wpcf7_load_js',
	static function (): bool {
		if ( ! is_singular() ) {
			return false;
		}
		$post = get_post();
		return $post && ( has_shortcode( $post->post_content, 'contact-form-7' ) || has_block( 'contact-form-7/contact-form-selector', $post ) );
	}
);

/**
 * Inline WordPress's small per-block stylesheets (navigation, buttons…) instead of
 * one render-blocking request each. Core inlines up to 20 KB by default; these
 * are tiny, so allow a little more.
 */
add_filter( 'styles_inline_size_limit', static fn(): int => 60000 );

/**
 * Chat widget trial (aibad.visco.autos), printed just before </body>.
 * Local only: the live site (WP_ENVIRONMENT_TYPE "production") never gets it.
 */
add_action(
	'wp_footer',
	static function (): void {
		if ( 'local' !== wp_get_environment_type() ) {
			return;
		}
		// The widget calls crypto.randomUUID(), which browsers only provide on HTTPS or
		// localhost; http://dawood.test is neither, so give it a fallback.
		echo "<script>if(window.crypto&&!crypto.randomUUID){crypto.randomUUID=function(){return([1e7]+-1e3+-4e3+-8e3+-1e11).replace(/[018]/g,function(c){return(c^crypto.getRandomValues(new Uint8Array(1))[0]&15>>c/4).toString(16)})}}</script>\n";
		echo '<script src="https://aibad.visco.autos/widget.js" data-business-id="cafe-dbow"></script>' . "\n";
	},
	100
);
