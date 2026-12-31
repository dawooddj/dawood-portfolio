<?php
/**
 * AI agents: llms.txt, Content Signals in robots.txt and a WebMCP-annotated contact form.
 *
 * - /llms.txt is built from live content, so it never goes stale.
 * - robots.txt gets a Content-Signal line: search and AI answers may use the site, AI training may not.
 * - The Contact Form 7 form carries WebMCP `toolname` / `tooldescription`, so a browser agent
 *   acting for its user can find and fill it. Submitting still goes through CF7's own checks.
 *
 * @package Dawood
 */

namespace Dawood\Agents;

defined( 'ABSPATH' ) || exit;

const CONTENT_SIGNAL = 'search=yes, ai-input=yes, ai-train=no';

/**
 * Markdown link line: "- [Title](url): note".
 */
function link_line( string $title, string $url, string $note = '' ): string {
	$title = trim( wp_strip_all_tags( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) ) );
	$note  = trim( wp_strip_all_tags( html_entity_decode( $note, ENT_QUOTES, 'UTF-8' ) ) );
	return '- [' . $title . '](' . esc_url_raw( $url ) . ')' . ( '' !== $note ? ': ' . $note : '' );
}

/**
 * The llms.txt body.
 */
function llms_txt(): string {
	$lines = [
		'# ' . get_bloginfo( 'name' ),
		'',
		'> ' . wp_strip_all_tags( html_entity_decode( get_bloginfo( 'description' ), ENT_QUOTES, 'UTF-8' ) ),
		'',
		'Portfolio of Dawood Mehmood, an AI-powered full-stack web developer in Lahore, Pakistan. His main work is WordPress (Elementor and other page builders, custom themes and plugins), plus WooCommerce, Shopify and other CMS sites built pixel-perfect from Figma, and full-stack web and desktop apps in Laravel, React, Next.js and Electron, vibe-coded with Claude Code.',
		'',
		'## Pages',
		'',
		link_line( 'Home', home_url( '/' ) ),
	];

	$pages = [
		'about'       => 'experience, skills, education and CV',
		'work'        => 'client projects by platform',
		'site-rescue' => 'fixing slow, broken or hacked WordPress sites',
		'contact'     => 'project enquiries',
		'blog'        => 'articles',
	];
	foreach ( $pages as $slug => $note ) {
		$url = 'work' === $slug ? get_post_type_archive_link( 'project' ) : null;
		if ( ! $url ) {
			$page = get_page_by_path( $slug );
			if ( ! $page || 'publish' !== $page->post_status ) {
				continue;
			}
			$url = get_permalink( $page );
		}
		$lines[] = link_line( 'work' === $slug ? 'Work' : get_the_title( $page ), $url, $note );
	}

	$sections = [
		'Projects' => [ 'post_type' => 'project', 'orderby' => [ 'menu_order' => 'ASC', 'date' => 'DESC' ] ],
		'Articles' => [ 'post_type' => 'post', 'orderby' => 'date' ],
	];
	foreach ( $sections as $heading => $args ) {
		$posts = get_posts( $args + [ 'post_status' => 'publish', 'numberposts' => 50, 'suppress_filters' => false ] );
		if ( ! $posts ) {
			continue;
		}
		$lines[] = '';
		$lines[] = '## ' . $heading;
		$lines[] = '';
		foreach ( $posts as $post ) {
			$lines[] = link_line( get_the_title( $post ), get_permalink( $post ), get_the_excerpt( $post ) );
		}
	}

	$lines[] = '';
	$lines[] = '## Optional';
	$lines[] = '';
	$lines[] = link_line( 'Sitemap', home_url( '/sitemap_index.xml' ) );

	return implode( "\n", $lines ) . "\n";
}

// Serve /llms.txt before WordPress looks for a page and answers 404.
add_action(
	'parse_request',
	static function ( \WP $wp ): void {
		if ( 'llms.txt' !== $wp->request ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text, links built with esc_url_raw.
		exit;
	}
);

// Content Signals (contentsignals.org) go in the "User-agent: *" group. Runs after Yoast's block.
add_filter(
	'robots_txt',
	static function ( string $output ): string {
		if ( str_contains( $output, 'Content-Signal:' ) ) {
			return $output;
		}
		$line = 'Content-Signal: ' . CONTENT_SIGNAL;
		if ( preg_match( '/^User-agent: \*\s*$/mi', $output ) ) {
			return preg_replace( '/^(User-agent: \*)\s*$/mi', "$1\n" . $line, $output, 1 );
		}
		return rtrim( $output ) . "\n\nUser-agent: *\n" . $line . "\n";
	},
	PHP_INT_MAX
);

// WebMCP declarative tool on the contact form.
add_filter(
	'wpcf7_form_additional_atts',
	static function ( array $atts ): array {
		$atts['toolname']        = 'contact_dawood_mehmood';
		$atts['tooldescription'] = 'Send a message or project enquiry to Dawood Mehmood, a WordPress and front-end web developer in Lahore. He replies by email.';
		return $atts;
	}
);
