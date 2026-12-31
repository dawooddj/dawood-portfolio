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

	refresh_seed_image( 'brand-social-card', 'assets/brand/social-card.png', 'Dawood Mehmood, WordPress & Front-End Developer' );
}

/**
 * Copy a re-rendered theme image over a seeded upload, keeping its URL, so Yoast's
 * settings and schema need no change.
 */
function refresh_seed_image( string $key, string $theme_path, string $alt ): void {
	$ids = get_posts(
		[
			'post_type'   => 'attachment',
			'meta_key'    => '_dawood_seed_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$src = get_theme_file_path( $theme_path );

	if ( ! $ids || ! is_readable( $src ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file = get_attached_file( $ids[0] );
	copy( $src, $file );
	wp_update_attachment_metadata( $ids[0], wp_generate_attachment_metadata( $ids[0], $file ) );
	wp_update_post( [ 'ID' => $ids[0], 'post_title' => $alt ] );
	update_post_meta( $ids[0], '_wp_attachment_image_alt', $alt );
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
 * Copy an image from the theme into uploads and attach it. Returns 0 on failure.
 */
function attach_theme_image( string $theme_path, string $name, string $alt, int $parent ): int {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file = trailingslashit( wp_upload_dir()['path'] ) . "dawood-{$name}.webp";

	if ( ! copy( get_theme_file_path( $theme_path ), $file ) ) {
		return 0;
	}

	$id = wp_insert_attachment(
		[
			'post_mime_type' => 'image/webp',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		],
		$file,
		$parent
	);

	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}

	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );

	return (int) $id;
}

/**
 * Publish a blog article once. The text is inc/migrations/{slug}.html; the cover was drawn
 * once with seed_post_image() and saved as assets/posts/{slug}.webp.
 *
 * @param string[] $tags Tag names.
 */
function add_article( string $slug, string $title, string $excerpt, string $category, array $tags ): void {
	if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
		return;
	}

	$term = term_exists( $category, 'category' );
	$term = $term ? $term : wp_insert_term( $category, 'category' );
	$id   = wp_insert_post(
		wp_slash(
			[
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_author'   => 1,
				'post_name'     => $slug,
				'post_title'    => $title,
				'post_excerpt'  => $excerpt,
				'post_content'  => (string) file_get_contents( get_theme_file_path( "inc/migrations/{$slug}.html" ) ), // phpcs:ignore WordPress.WP.AlternativeFunctions
				'post_category' => is_array( $term ) ? [ (int) $term['term_id'] ] : [],
				'tags_input'    => $tags,
			]
		)
	);

	if ( ! $id || is_wp_error( $id ) ) {
		return;
	}

	update_post_meta( $id, '_yoast_wpseo_metadesc', $excerpt );

	$cover = attach_theme_image( "assets/posts/{$slug}.webp", "post-{$slug}", 'Cover for the article "' . $title . '"', $id );

	if ( $cover ) {
		set_post_thumbnail( $id, $cover );
	}
}

/**
 * 5: blog post "I connected Claude Code to Elementor with MCP…" (08-12-2026).
 */
function migration_5(): void {
	add_article(
		'claude-code-elementor-mcp',
		'I connected Claude Code to Elementor with MCP and built a page without opening the editor',
		"I connected Claude Code to Elementor's built-in MCP server and built a draft page in four calls. Setup, gotchas and free vs Pro limits.",
		'WordPress',
		[ 'Elementor', 'MCP', 'Claude Code' ]
	);
}

/**
 * 6: blog post on the PageSpeed scores, and this site as a project on the Work page
 * (08-12-2026). The four results are the desktop PageSpeed Insights scores of the live
 * home page, measured by Dawood on 08-12-2026.
 */
function migration_6(): void {
	add_article(
		'pagespeed-100-wordpress-claude-code',
		'How I got 100 in all four PageSpeed scores on my WordPress portfolio, working with Claude Code',
		'My WordPress portfolio scores 100 across PageSpeed on desktop. What got it there, and which parts Claude Code did.',
		'Performance',
		[ 'PageSpeed', 'Lighthouse', 'Claude Code' ]
	);

	if ( get_page_by_path( 'dawood-portfolio', OBJECT, 'project' ) ) {
		return;
	}

	// The Work page sorts by date: place it after the three featured projects.
	$fourth = get_posts(
		[
			'post_type'   => 'project',
			'numberposts' => 1,
			'offset'      => 3,
		]
	);
	$results = [];

	foreach ( [ 'Performance', 'Accessibility', 'Best Practices', 'SEO' ] as $label ) {
		$results[] = [
			'field_dawood_project_results_before' => '',
			'field_dawood_project_results_after'  => '100',
			'field_dawood_project_results_label'  => "PageSpeed {$label} (desktop)",
		];
	}

	add_project(
		'dawood-portfolio',
		'Dawood Mehmood Portfolio',
		'My own site: a custom WordPress block theme with no page builder, built with Claude Code. It scores 100 in all four PageSpeed categories on desktop.',
		$fourth ? gmdate( 'Y-m-d H:i:s', strtotime( $fourth[0]->post_date ) + MINUTE_IN_SECONDS ) : '',
		'Custom WordPress',
		[
			'live_url'  => 'https://dawoodmehmood.site/',
			'client'    => 'Personal project',
			'company'   => '',
			'role'      => 'WordPress Developer',
			'year'      => 2026,
			'stack'     => 'WordPress, block theme, theme.json, Vite, SCSS, GSAP, Secure Custom Fields, Claude Code',
			'challenge' => 'A portfolio with bold colours and scroll animation can easily get slow or hard to read. A Lighthouse audit on every type of page keeps both in check before a change goes live.',
			'results'   => $results,
		]
	);
}

/**
 * Publish a Work project once. The text is inc/migrations/{slug}.html; the cover and the
 * full-page image are assets/projects/{slug}-cover.webp and -page.webp (scripts/mockups).
 *
 * @param array<string, mixed> $fields Project fields by name, without gallery and featured.
 * @param array<string, mixed> $media  Optional cover_alt, page_alt, page_caption, screens (captions).
 */
function add_project( string $slug, string $title, string $excerpt, string $date, string $platform, array $fields, array $media = [] ): void {
	if ( get_page_by_path( $slug, OBJECT, 'project' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$id = wp_insert_post(
		wp_slash(
			[
				'post_type'    => 'project',
				'post_status'  => 'publish',
				'post_author'  => 1,
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'post_date'    => $date,
			]
		)
	);

	if ( ! $id || is_wp_error( $id ) ) {
		return;
	}

	// $media lets apps say "app" and "screen" instead of "website" and "home page".
	$page_alt = $media['page_alt'] ?? "Full home page of the {$title} website";
	$cover    = attach_theme_image( "assets/projects/{$slug}-cover.webp", "project-{$slug}", $media['cover_alt'] ?? "Desktop and mobile mock-up of the {$title} website", $id );
	$page     = attach_theme_image( "assets/projects/{$slug}-page.webp", "project-page-{$slug}", $page_alt, $id );
	$content  = (string) file_get_contents( get_theme_file_path( "inc/migrations/{$slug}.html" ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$image    = static fn( int $img, string $alt, string $caption ): string => "\n<!-- wp:image {\"id\":{$img},\"sizeSlug\":\"large\",\"linkDestination\":\"none\",\"className\":\"is-style-framed\"} -->\n"
		. '<figure class="wp-block-image size-large is-style-framed"><img src="' . esc_url( wp_get_attachment_image_url( $img, 'large' ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $img . '"/>'
		. '<figcaption class="wp-element-caption">' . esc_html( $caption ) . "</figcaption></figure>\n<!-- /wp:image -->";

	if ( $page ) {
		$content .= $image( $page, $page_alt, $media['page_caption'] ?? 'The home page on desktop.' );
	}

	$gallery = array_filter( [ $page ] );

	// Extra screens: assets/projects/{slug}-screen-{n}.webp, captions in order.
	foreach ( $media['screens'] ?? [] as $n => $caption ) {
		$shot = attach_theme_image( "assets/projects/{$slug}-screen-" . ( $n + 1 ) . '.webp', "project-{$slug}-screen-" . ( $n + 1 ), "{$title}: {$caption}", $id );

		if ( $shot ) {
			$content  .= $image( $shot, "{$title}: {$caption}", $caption );
			$gallery[] = $shot;
		}
	}

	wp_update_post(
		wp_slash(
			[
				'ID'           => $id,
				'post_content' => $content,
			]
		)
	);

	if ( $cover ) {
		set_post_thumbnail( $id, $cover );
	}

	$term = term_exists( $platform, 'platform' );

	if ( is_array( $term ) ) {
		wp_set_object_terms( $id, [ (int) $term['term_id'] ], 'platform' );
	}

	$fields += [
		'gallery'  => array_values( $gallery ),
		'featured' => 0,
	];

	foreach ( $fields as $name => $value ) {
		update_field( "field_dawood_project_{$name}", $value, $id );
	}
}

/**
 * 7: share card and Person schema image use the new portrait (08-12-2026).
 */
function migration_7(): void {
	refresh_seed_image( 'brand-social-card', 'assets/brand/social-card.png', 'Dawood Mehmood, WordPress & Front-End Developer' );
	refresh_seed_image( 'brand-avatar', 'assets/brand/avatar.png', 'Cartoon portrait of Dawood Mehmood in a blue hoodie' );
}

/**
 * 8: the PageSpeed Insights screenshot (desktop, 08-12-2026) on the portfolio project, as proof.
 */
function migration_8(): void {
	$project = get_page_by_path( 'dawood-portfolio', OBJECT, 'project' );
	$alt     = 'PageSpeed Insights on desktop: 100 for Performance, Accessibility, Best Practices and SEO';

	if ( ! $project || str_contains( $project->post_content, 'PageSpeed Insights on desktop' ) ) {
		return;
	}

	$id = attach_theme_image( 'assets/projects/dawood-portfolio-pagespeed.webp', 'project-pagespeed-dawood-portfolio', $alt, $project->ID );

	if ( ! $id ) {
		return;
	}

	$proof = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">The result</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:image {\"id\":{$id},\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"is-style-framed\"} -->\n"
		. '<figure class="wp-block-image size-full is-style-framed"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'full' ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/>'
		. "<figcaption class=\"wp-element-caption\">PageSpeed Insights for the home page on desktop, 8 December 2026.</figcaption></figure>\n<!-- /wp:image -->\n\n";
	$intro = "<!-- wp:paragraph -->\n<p>I wrote up the details";

	replace_in_post( $project->ID, [ $intro => $proof . $intro ] );
}

/**
 * 9: Sitekeep, the concept Elementor site built through Elementor's MCP server, on the Work
 * page after this portfolio (08-12-2026). Local only, so no live link.
 */
function migration_9(): void {
	$after = get_page_by_path( 'dawood-portfolio', OBJECT, 'project' );

	add_project(
		'sitekeep',
		'Sitekeep',
		'A concept Elementor site for a WordPress care service, built with Claude Code through Elementor’s MCP server on the free version of Elementor.',
		$after ? gmdate( 'Y-m-d H:i:s', strtotime( $after->post_date ) - 30 ) : '',
		'Elementor + Figma',
		[
			'live_url'  => '',
			'client'    => 'Concept site',
			'company'   => '',
			'role'      => 'WordPress & Elementor Developer',
			'year'      => 2026,
			'stack'     => 'WordPress, Elementor 4.4 (free), Hello Elementor, Elementor MCP, Claude Code',
			'challenge' => 'Finding out whether an AI tool can build a full Elementor site through MCP, and where the free version of Elementor stops.',
			'results'   => [],
		]
	);
}

/**
 * 12: the Elementor MCP article links to the Sitekeep project it led to (09-12-2026).
 */
function migration_12(): void {
	$post = get_page_by_path( 'claude-code-elementor-mcp', OBJECT, 'post' );

	if ( ! $post || str_contains( $post->post_content, '/work/sitekeep/' ) ) {
		return;
	}

	$link = "\n\n<!-- wp:paragraph -->\n<p>Since then I have built a full seven-page concept site this way, on the free version of Elementor: <a href=\"/work/sitekeep/\">Sitekeep</a>, on my Work page.</p>\n<!-- /wp:paragraph -->";
	wp_update_post( wp_slash( [ 'ID' => $post->ID, 'post_content' => rtrim( $post->post_content ) . $link ] ) );
}

/**
 * 13: new Sitekeep cover: the phone frame's notch no longer covers the header, and the hero
 * avatars no longer overlap their text on phones (09-12-2026). New file name for the CDN.
 */
function migration_13(): void {
	$project = get_page_by_path( 'sitekeep', OBJECT, 'project' );

	if ( ! $project ) {
		return;
	}

	$id = attach_theme_image( 'assets/projects/sitekeep-cover.webp', 'project-sitekeep-v2', 'Desktop and mobile mock-up of the Sitekeep website', $project->ID );

	if ( $id ) {
		set_post_thumbnail( $project->ID, $id );
	}
}

/**
 * 14: "Web Developer" in the home and About search titles, to match the CV and LinkedIn
 * (09-12-2026). Keeps "WordPress & Front-End", which already ranks for the name.
 */
function migration_14(): void {
	$seo = [
		'home'  => [ 'Dawood Mehmood | WordPress & Front-End Web Developer, Lahore', 'Web developer in Lahore: custom WordPress, Elementor, WooCommerce and Shopify sites, plus React and Next.js front ends. Built from Figma, fast and secure.' ],
		'about' => [ 'Dawood Mehmood, Web Developer CV | WordPress & Front-End, Lahore', null ],
	];

	foreach ( $seo as $slug => [ $title, $desc ] ) {
		$page = get_page_by_path( $slug );

		if ( ! $page ) {
			continue;
		}

		update_post_meta( $page->ID, '_yoast_wpseo_title', $title );

		if ( $desc ) {
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $desc );
		}

		wp_update_post( [ 'ID' => $page->ID ] ); // Lets Yoast rebuild the page's indexable.
	}
}

/**
 * 15: the Rex Technologies job and the Radstone role through it ended on 30-12-2026.
 * Both get an end date (no more "Present") and past-tense bullets, as in the seed data.
 */
function migration_15(): void {
	$past = [
		'Build and maintain custom'   => 'Built and maintained custom',
		'Oversee ongoing maintenance' => 'Oversaw ongoing maintenance',
		'Lead and coordinate a team of developers, manage client communication end to end, and develop custom' => 'Led and coordinated a team of developers, managed client communication end to end, and developed custom',
		'Recover hacked websites, remove malware, and manage hosting' => 'Recovered hacked websites, removed malware, and managed hosting',
		'Perform site recovery'                => 'Performed site recovery',
		'Use Git for version control'          => 'Used Git for version control',
		'Work with the team on front-end UI'   => 'Worked with the team on front-end UI',
		'Deliver projects for international'   => 'Delivered projects for international',
	];

	foreach ( [ 'radstone-group-custom-wordpress-developer', 'rex-technologies-team-lead-cms-developer' ] as $slug ) {
		$role = get_page_by_path( $slug, OBJECT, 'experience' );

		if ( ! $role ) {
			continue;
		}

		update_field( 'end_date', '20261230', $role->ID );
		update_field( 'current', 0, $role->ID );
		replace_in_post( $role->ID, $past );
	}
}

/**
 * 16: four new case studies (31-12-2026): the spare-parts POS app (client), Qualified Care
 * Leads (WordPress), and two personal Next.js projects. They sit right after the three
 * featured projects. New platform tab "Web apps" for the apps.
 */
function migration_16(): void {
	foreach ( [ 'Web apps', 'React / Next.js' ] as $name ) {
		if ( ! term_exists( $name, 'platform' ) ) {
			wp_insert_term( $name, 'platform' );
		}
	}

	$third = get_posts(
		[
			'post_type'   => 'project',
			'numberposts' => 1,
			'offset'      => 2,
		]
	);
	$at    = static fn( int $seconds ): string => $third ? gmdate( 'Y-m-d H:i:s', strtotime( $third[0]->post_date ) - $seconds ) : '';
	$app   = static fn( string $title ): array => [
		'cover_alt'    => "Mock-up of the {$title} app on a desktop screen",
		'page_alt'     => "{$title}: main screen",
		'page_caption' => 'The main screen on desktop.',
	];

	add_project(
		'spare-parts-manager',
		'Spare Parts Manager',
		'An offline Windows app for a car spare-parts shop: point of sale, stock, customer credit (khata), payroll and reports. Built with Electron, React and SQLite.',
		$at( 10 ),
		'Web apps',
		[
			'live_url'  => '',
			'client'    => 'Car spare-parts shop, Pakistan',
			'company'   => '',
			'role'      => 'Full-Stack Developer',
			'year'      => 2026,
			'stack'     => 'Electron, React 19, Tailwind CSS 4, SQLite, Recharts, ExcelJS, Vitest, Claude Code',
			'challenge' => 'Power cuts are common, so every sale is written to disk before the app moves on, and money is stored in whole paisa so totals never drift.',
			'results'   => [],
		],
		[ 'page_alt' => 'Spare Parts Manager: sales summary report', 'page_caption' => 'Reports print, save as PDF or open in Excel.', 'screens' => [ 'Point of sale screen', 'Products and stock', 'Customers and khata balances' ] ] + $app( 'Spare Parts Manager' )
	);

	add_project(
		'qualified-care-leads',
		'Qualified Care Leads',
		'A lead-generation site for care, insurance and home-service companies: a custom WordPress block theme plus a leads plugin with secure, tested forms.',
		$at( 20 ),
		'Custom WordPress',
		[
			'live_url'  => '',
			'client'    => 'Qualified Care Leads',
			'company'   => '',
			'role'      => 'WordPress Developer',
			'year'      => 2026,
			'stack'     => 'WordPress, custom block theme, custom plugin, PHP, JavaScript, automated tests, Claude Code',
			'challenge' => 'Every enquiry is a lead the business pays for, so forms must never lose or duplicate one, and must work even without JavaScript.',
			'results'   => [],
		]
	);

	add_project(
		'siteops',
		'SiteOps',
		'My own early-stage app for agencies: it watches client WordPress sites, tests updates on staging and asks a person before touching a live site.',
		$at( 30 ),
		'Web apps',
		[
			'live_url'  => '',
			'client'    => 'Personal project',
			'company'   => '',
			'role'      => 'Full-Stack Developer',
			'year'      => 2026,
			'stack'     => 'Next.js 16, React 19, TypeScript, Tailwind CSS 4, Zod, Drizzle ORM, Claude Code',
			'challenge' => 'An AI that can change live client sites must be trustworthy, so the safety rules are plain code, not the AI’s judgement.',
			'results'   => [],
		],
		[ 'page_caption' => 'Every client site at a glance.', 'screens' => [ 'Sites with uptime, updates and SSL', 'Approval queue', 'Activity log' ] ] + $app( 'SiteOps' )
	);

	add_project(
		'nextjs-portfolio',
		'Next.js Portfolio',
		'An experimental second portfolio in Next.js, with my name drawn in 3D particles that react to the mouse.',
		$at( 40 ),
		'React / Next.js',
		[
			'live_url'  => '',
			'client'    => 'Personal project',
			'company'   => '',
			'role'      => 'Front-End Developer & Designer',
			'year'      => 2026,
			'stack'     => 'Next.js 16, React 19, Three.js, GSAP, TypeScript, Claude Code',
			'challenge' => 'Keeping a heavy 3D hero smooth while every page stays static and fast.',
			'results'   => [],
		]
	);

	// New title: "AI-Powered Full-Stack Web Developer", WordPress still named first.
	$seo = [
		'home'  => [ 'Dawood Mehmood | AI-Powered Full-Stack Web Developer', 'AI-powered full-stack web developer in Lahore: custom WordPress, Elementor and Shopify sites with pixel-perfect design, plus Laravel, React and Next.js web apps.' ],
		'about' => [ 'Dawood Mehmood, Full-Stack Web Developer CV | WordPress, Lahore', null ],
	];

	foreach ( $seo as $slug => [ $title, $desc ] ) {
		$page = get_page_by_path( $slug );

		if ( ! $page ) {
			continue;
		}

		update_post_meta( $page->ID, '_yoast_wpseo_title', $title );

		if ( $desc ) {
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $desc );
		}

		wp_update_post( [ 'ID' => $page->ID ] ); // Lets Yoast rebuild the page's indexable.
	}
}

/**
 * 17: HR COD case study (31-12-2026): HR, payroll and finance system built for Rextech.
 * Screenshots from a demo copy with renamed people; no money screens. Placed first after
 * the featured three, above Spare Parts Manager.
 */
function migration_17(): void {
	$pos = get_page_by_path( 'spare-parts-manager', OBJECT, 'project' );

	add_project(
		'hr-cod',
		'HR COD',
		'An HR, payroll and finance system for Rextech, a Lahore software company: staff, attendance, leave, payroll with Pakistani tax, hiring, reviews and accounts. Built with Laravel and React.',
		$pos ? gmdate( 'Y-m-d H:i:s', strtotime( $pos->post_date ) + 5 ) : '',
		'Web apps',
		[
			'live_url'  => '',
			'client'    => 'Rextech',
			'company'   => '',
			'role'      => 'Full-Stack Developer',
			'year'      => 2026,
			'stack'     => 'Laravel 13, PHP 8.4, React 19, TypeScript, Inertia, Tailwind CSS 4, PostgreSQL, Claude Code',
			'challenge' => 'Payroll must be right to the rupee from the first month, so December runs in the app and in Excel side by side before the spreadsheets are retired.',
			'results'   => [],
		],
		[
			'cover_alt'    => 'Mock-up of the HR COD app on a desktop screen, showing the People page',
			'page_alt'     => 'HR COD: daily attendance from the fingerprint machine',
			'page_caption' => 'Daily attendance, imported from the office fingerprint machine.',
			'screens'      => [ 'Performance reviews' ],
		]
	);
}

/**
 * 18: Design showcase page at /designs/ (31-12-2026). The demos themselves are files in
 * designs/<slug>/, served by inc/designs.php.
 */
function migration_18(): void {
	if ( get_page_by_path( 'designs' ) ) {
		return;
	}

	$id = wp_insert_post(
		wp_slash(
			[
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => 'designs',
				'post_title'   => 'Design showcase',
				'post_content' => '<!-- wp:pattern {"slug":"dawood/designs"} /-->',
			]
		)
	);

	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_yoast_wpseo_title', 'Design Showcase: Concept Website Designs | Dawood Mehmood' );
		update_post_meta( $id, '_yoast_wpseo_metadesc', 'Concept homepages in different visual styles, from gradient SaaS to dark restaurant and glassmorphism dashboards, designed and built by Dawood Mehmood.' );
	}
}

/**
 * 10: Desk illustration under the contact details on the Contact page (08-12-2026).
 */
function migration_10(): void {
	$page = get_page_by_path( 'contact' );
	$alt  = 'Illustration of a desk with a laptop and a large monitor showing code';
	$at   = $page ? strpos( $page->post_content, 'Requesting my CV' ) : false;
	$end  = false === $at ? false : strpos( $page->post_content, '<!-- /wp:paragraph -->', $at );

	if ( false === $end || str_contains( $page->post_content, 'dawood-contact-desk' ) ) {
		return;
	}

	$end += strlen( '<!-- /wp:paragraph -->' );

	$id = attach_theme_image( 'assets/illustrations/desk-setup.webp', 'contact-desk', $alt, $page->ID );

	if ( ! $id ) {
		return;
	}

	$image = "\n\n<!-- wp:image {\"id\":{$id},\"sizeSlug\":\"large\",\"linkDestination\":\"none\",\"className\":\"is-style-framed\"} -->\n"
		. '<figure class="wp-block-image size-large is-style-framed"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure>'
		. "\n<!-- /wp:image -->";

	wp_update_post(
		[
			'ID'           => $page->ID,
			'post_content' => wp_slash( substr_replace( $page->post_content, $image, $end, 0 ) ),
		]
	);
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
			6 => __NAMESPACE__ . '\migration_6',
			7 => __NAMESPACE__ . '\migration_7',
			8 => __NAMESPACE__ . '\migration_8',
			9 => __NAMESPACE__ . '\migration_9',
			10 => __NAMESPACE__ . '\migration_10',
			11 => __NAMESPACE__ . '\migration_10', // Rerun: 10's first text match missed the live page.
			12 => __NAMESPACE__ . '\migration_12',
			13 => __NAMESPACE__ . '\migration_13',
			14 => __NAMESPACE__ . '\migration_14',
			15 => __NAMESPACE__ . '\migration_15',
			16 => __NAMESPACE__ . '\migration_16',
			17 => __NAMESPACE__ . '\migration_17',
			18 => __NAMESPACE__ . '\migration_18',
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
