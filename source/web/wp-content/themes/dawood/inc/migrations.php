<?php
/**
 * One-off content migrations for sites already seeded (the live site cannot run
 * scripts/seed-content.php). Each runs once, then records its number in the
 * `dawood_migration` option. Locally the seed has already applied the same
 * changes, so the replacements find nothing to change.
 *
 * @package Dawood
 */

namespace Dawood\Migrations;

defined( 'ABSPATH' ) || exit;

/**
 * Replace exact strings in a post's content, if found.
 *
 * @param array<string, string> $pairs Old => new.
 */
function replace_in_post( int $id, array $pairs ): void {
	$post = get_post( $id );

	if ( ! $post ) {
		return;
	}

	$content = str_replace( array_keys( $pairs ), array_values( $pairs ), $post->post_content );

	if ( $content !== $post->post_content ) {
		wp_update_post( wp_slash( [ 'ID' => $id, 'post_content' => $content ] ) );
	}
}

/**
 * 1: "WordPress & Front-End Developer" positioning (29-11-2026).
 */
function migration_1(): void {
	update_option( 'blogdescription', 'WordPress & front-end developer' );

	wp_update_user(
		[
			'ID'          => 1,
			'description' => 'WordPress and front-end developer from Lahore. Custom WordPress, Elementor and Shopify sites built pixel-perfect from Figma.',
		]
	);

	$seo = [
		'home'    => [ 'Dawood Mehmood | WordPress & Front-End Developer', 'WordPress and front-end developer in Lahore. Custom WordPress, Elementor and Shopify sites built pixel-perfect from Figma, fast and secure.' ],
		'about'   => [ 'About Dawood Mehmood | WordPress & Front-End Developer, CV', 'Experience, skills and education of Dawood Mehmood: WordPress and front-end developer and team lead with 4+ years building custom WordPress, Elementor, Shopify and HubSpot sites.' ],
		'contact' => [ 'Contact Dawood Mehmood | Hire a WordPress & Front-End Developer', 'Contact Dawood Mehmood about a WordPress or front-end role, a custom WordPress, Elementor or Shopify build, a Figma-to-code project, or a slow or hacked website.' ],
	];

	foreach ( $seo as $slug => [ $title, $desc ] ) {
		$page = get_page_by_path( $slug );

		if ( ! $page ) {
			continue;
		}

		update_post_meta( $page->ID, '_yoast_wpseo_title', $title );
		update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $desc );
		wp_update_post( [ 'ID' => $page->ID ] ); // Lets Yoast rebuild the page's indexable.
	}

	$contact = get_page_by_path( 'contact' );

	if ( $contact ) {
		replace_in_post(
			$contact->ID,
			[
				'Hiring a front-end or WordPress developer,'  => 'Hiring a WordPress or front-end developer,',
				'Full-time front-end or WordPress roles, remote or on-site' => 'Full-time WordPress or front-end roles, remote or on-site',
				'Figma designs built pixel-perfect in React, Next.js, WordPress or HTML and CSS' => 'Figma designs built pixel-perfect in WordPress, Elementor, Shopify or HTML and CSS',
				'Custom WordPress themes and Gutenberg blocks, Shopify and HubSpot builds' => 'Custom WordPress themes and Gutenberg blocks, WooCommerce, Shopify and HubSpot builds',
			]
		);
	}

	$git  = "<li>Use Git for version control across all development work.</li>\n<!-- /wp:list-item -->";
	$next = "\n\n<!-- wp:list-item -->\n<li>Work with the team on front-end UI for Next.js projects.</li>\n<!-- /wp:list-item -->";
	$rex  = get_posts(
		[
			'post_type'   => 'experience',
			'post_status' => 'publish',
			'title'       => 'Team Lead & CMS Developer',
			'numberposts' => 1,
		]
	);

	if ( $rex && ! str_contains( $rex[0]->post_content, 'Next.js projects' ) ) {
		replace_in_post( $rex[0]->ID, [ $git => $git . $next ] );
	}

	// Share card: copy the theme's re-rendered image over the uploaded one.
	$card = get_posts(
		[
			'post_type'   => 'attachment',
			'meta_key'    => '_dawood_seed_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => 'brand-social-card', // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$src  = get_theme_file_path( 'assets/brand/social-card.png' );

	if ( $card && is_readable( $src ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$file = get_attached_file( $card[0] );
		copy( $src, $file );
		wp_update_attachment_metadata( $card[0], wp_generate_attachment_metadata( $card[0], $file ) );
		wp_update_post( [ 'ID' => $card[0], 'post_title' => 'Dawood Mehmood, WordPress & Front-End Developer' ] );
		update_post_meta( $card[0], '_wp_attachment_image_alt', 'Dawood Mehmood, WordPress & Front-End Developer' );
	}
}

/**
 * 2: contact form messages go to the Gmail inbox, not the site admin email (29-11-2026).
 */
function migration_2(): void {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}

	$forms = get_posts(
		[
			'post_type'   => 'wpcf7_contact_form',
			'title'       => 'Contact',
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$cf    = $forms ? \WPCF7_ContactForm::get_instance( $forms[0] ) : null;

	if ( $cf ) {
		$props                      = $cf->get_properties();
		$props['mail']['recipient'] = 'dawoodmehmood8150@gmail.com';
		$cf->set_properties( $props );
		$cf->save();
	}
}

/**
 * 3: contact form subject option without Next.js (29-11-2026).
 */
function migration_3(): void {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}

	$forms = get_posts(
		[
			'post_type'   => 'wpcf7_contact_form',
			'title'       => 'Contact',
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$cf    = $forms ? \WPCF7_ContactForm::get_instance( $forms[0] ) : null;

	if ( $cf ) {
		$props         = $cf->get_properties();
		$props['form'] = str_replace( '"A front-end or React / Next.js project"', '"A front-end or Figma-to-code project"', $props['form'] );
		$cf->set_properties( $props );
		$cf->save();
	}
}

/**
 * 4: "WordPress site rescue" service page, contact form subject can be preset from the
 * URL (?your-subject=…), contact page links to the rescue page (07-12-2026).
 */
function migration_4(): void {
	if ( ! get_page_by_path( 'site-rescue' ) ) {
		$id = wp_insert_post(
			wp_slash(
				[
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => 'site-rescue',
					'post_title'   => 'WordPress site rescue',
					'post_content' => '<!-- wp:pattern {"slug":"dawood/site-rescue"} /-->',
				]
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_yoast_wpseo_title', 'WordPress Site Rescue: Hacked, Broken or Slow Sites Fixed | Dawood Mehmood' );
			update_post_meta( $id, '_yoast_wpseo_metadesc', 'Hacked, broken or slow WordPress site? Malware removal, white screen and critical error fixes, broken updates and speed fixes, then security hardening so it stays fixed.' );
		}
	}

	$contact = get_page_by_path( 'contact' );

	if ( $contact ) {
		replace_in_post(
			$contact->ID,
			[ '<li>Speed fixes, security hardening and hacked-site recovery</li>' => '<li>Speed fixes, security hardening and <a href="/site-rescue/">hacked-site recovery</a></li>' ]
		);
	}

	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}

	$forms = get_posts(
		[
			'post_type'   => 'wpcf7_contact_form',
			'title'       => 'Contact',
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$cf    = $forms ? \WPCF7_ContactForm::get_instance( $forms[0] ) : null;

	if ( $cf && ! str_contains( $cf->get_properties()['form'], 'your-subject default:get' ) ) {
		$props         = $cf->get_properties();
		$props['form'] = str_replace( '[select your-subject "', '[select your-subject default:get "', $props['form'] );
		$cf->set_properties( $props );
		$cf->save();
	}
}

/**
 * 5: blog post "I connected Claude Code to Elementor with MCP…" with its cover (08-12-2026).
 * The article is inc/migrations/claude-code-elementor-mcp.html; the cover was drawn once
 * with seed_post_image() and saved in assets/posts/.
 */
function migration_5(): void {
	$slug = 'claude-code-elementor-mcp';

	if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
		return;
	}

	$title    = 'I connected Claude Code to Elementor with MCP and built a page without opening the editor';
	$excerpt  = "I connected Claude Code to Elementor's built-in MCP server and built a draft page in four calls. Setup, gotchas and free vs Pro limits.";
	$category = term_exists( 'WordPress', 'category' );
	$category = $category ? $category : wp_insert_term( 'WordPress', 'category' );
	$id       = wp_insert_post(
		wp_slash(
			[
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_author'   => 1,
				'post_name'     => $slug,
				'post_title'    => $title,
				'post_excerpt'  => $excerpt,
				'post_content'  => (string) file_get_contents( get_theme_file_path( "inc/migrations/{$slug}.html" ) ), // phpcs:ignore WordPress.WP.AlternativeFunctions
				'post_category' => is_array( $category ) ? [ (int) $category['term_id'] ] : [],
				'tags_input'    => [ 'Elementor', 'MCP', 'Claude Code' ],
			]
		)
	);

	if ( ! $id || is_wp_error( $id ) ) {
		return;
	}

	update_post_meta( $id, '_yoast_wpseo_metadesc', $excerpt );

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file = trailingslashit( wp_upload_dir()['path'] ) . "dawood-post-{$slug}.webp";

	if ( copy( get_theme_file_path( "assets/posts/{$slug}.webp" ), $file ) ) {
		$alt   = 'Cover for the article "' . $title . '"';
		$cover = wp_insert_attachment(
			[
				'post_mime_type' => 'image/webp',
				'post_title'     => $alt,
				'post_status'    => 'inherit',
			],
			$file,
			$id
		);

		wp_update_attachment_metadata( $cover, wp_generate_attachment_metadata( $cover, $file ) );
		update_post_meta( $cover, '_wp_attachment_image_alt', $alt );
		set_post_thumbnail( $id, $cover );
	}
}

add_action(
	'init',
	static function (): void {
		$done       = (int) get_option( 'dawood_migration', 0 );
		$migrations = [
			1 => __NAMESPACE__ . '\migration_1',
			2 => __NAMESPACE__ . '\migration_2',
			3 => __NAMESPACE__ . '\migration_3',
			4 => __NAMESPACE__ . '\migration_4',
			5 => __NAMESPACE__ . '\migration_5',
		];

		foreach ( $migrations as $number => $migration ) {
			if ( $number > $done ) {
				// Claim the number first so a second request running at the same time skips it.
				update_option( 'dawood_migration', $number, false );
				$migration();
			}
		}
	},
	99
);
