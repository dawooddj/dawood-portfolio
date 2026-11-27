<?php
/**
 * Local content seed: site settings, experience, placeholder projects, blog posts,
 * pages, contact form and Yoast SEO settings. Safe to run again (updates in place).
 *
 *   cd source && php vendor/wp-cli/wp-cli/php/boot-fs.php --path=web eval-file ../scripts/seed-content.php
 *
 * Cover images are generated with PHP GD (neobrutalist placeholder mock-ups), so no
 * stock images are downloaded. Replace them with real screenshots later.
 *
 * @package Dawood
 */

defined( 'ABSPATH' ) || exit( 'Run through WP-CLI eval-file.' );

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/post.php';

$data = require __DIR__ . '/seed/content.php';

const DAWOOD_PALETTE = [
	'paper' => '#fffbf2',
	'ink'   => '#121212',
	'cobalt'=> '#3a3af5',
	'sun'   => '#ffd23f',
	'coral' => '#ff7a59',
	'mint'  => '#8ee3c8',
	'lilac' => '#c8b6ff',
	'sky'   => '#9ad0ff',
	'lime'  => '#c6f432',
];

function seed_log( string $msg ): void {
	WP_CLI::log( $msg );
}

/* --------------------------------------------------------------------------
 * Images (GD)
 * ----------------------------------------------------------------------- */

function seed_font(): string {
	foreach ( [ 'C:/Windows/Fonts/arialbd.ttf', 'C:/Windows/Fonts/segoeuib.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf' ] as $f ) {
		if ( is_readable( $f ) ) {
			return $f;
		}
	}
	return '';
}

function seed_rgb( $im, string $hex ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocate( $im, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/** Rectangle with an ink border and a hard offset shadow. */
function seed_box( $im, int $x1, int $y1, int $x2, int $y2, string $fill, int $border = 8, int $shadow = 18 ): void {
	$ink = seed_rgb( $im, DAWOOD_PALETTE['ink'] );
	if ( $shadow ) {
		imagefilledrectangle( $im, $x1 + $shadow, $y1 + $shadow, $x2 + $shadow, $y2 + $shadow, $ink );
	}
	imagefilledrectangle( $im, $x1, $y1, $x2, $y2, $ink );
	imagefilledrectangle( $im, $x1 + $border, $y1 + $border, $x2 - $border, $y2 - $border, seed_rgb( $im, $fill ) );
}

function seed_circle( $im, int $cx, int $cy, int $d, string $fill, int $border = 6 ): void {
	imagefilledellipse( $im, $cx, $cy, $d, $d, seed_rgb( $im, DAWOOD_PALETTE['ink'] ) );
	imagefilledellipse( $im, $cx, $cy, $d - 2 * $border, $d - 2 * $border, seed_rgb( $im, $fill ) );
}

/** Word-wrapped TTF text. Returns the y below the last line. */
function seed_text( $im, string $text, int $x, int $y, int $size, int $max_w, string $hex, float $lh = 1.12 ): int {
	$font = seed_font();
	$col  = seed_rgb( $im, $hex );
	if ( ! $font ) {
		imagestring( $im, 5, $x, $y, $text, $col );
		return $y + 20;
	}
	$line  = '';
	$lines = [];
	foreach ( explode( ' ', $text ) as $word ) {
		$try = trim( "$line $word" );
		$box = imagettfbbox( $size, 0, $font, $try );
		if ( ( $box[2] - $box[0] ) > $max_w && '' !== $line ) {
			$lines[] = $line;
			$line    = $word;
		} else {
			$line = $try;
		}
	}
	$lines[] = $line;
	foreach ( $lines as $l ) {
		$y += (int) ( $size * $lh * 1.33 );
		imagettftext( $im, $size, 0, $x, $y, $col, $font, $l );
	}
	return $y;
}

function seed_star( $im, int $cx, int $cy, int $r, string $fill ): void {
	$pts = [];
	for ( $i = 0; $i < 24; $i++ ) {
		$rad   = ( $i % 2 ) ? $r * 0.62 : $r;
		$a     = M_PI * 2 * $i / 24 - M_PI / 2;
		$pts[] = (int) ( $cx + cos( $a ) * $rad );
		$pts[] = (int) ( $cy + sin( $a ) * $rad );
	}
	$ink    = seed_rgb( $im, DAWOOD_PALETTE['ink'] );
	$shadow = [];
	foreach ( $pts as $k => $v ) {
		$shadow[] = $v + 10;
	}
	imagefilledpolygon( $im, $shadow, $ink );
	imagefilledpolygon( $im, $pts, seed_rgb( $im, $fill ) );
	imagesetthickness( $im, 6 );
	imagepolygon( $im, $pts, $ink );
	imagesetthickness( $im, 1 );
}

function seed_canvas( string $bg ) {
	$im = imagecreatetruecolor( 1600, 1000 );
	imagefilledrectangle( $im, 0, 0, 1600, 1000, seed_rgb( $im, $bg ) );
	$dot = imagecolorallocatealpha( $im, 18, 18, 18, 100 );
	for ( $x = 20; $x < 1600; $x += 40 ) {
		for ( $y = 20; $y < 1000; $y += 40 ) {
			imagefilledellipse( $im, $x, $y, 5, 5, $dot );
		}
	}
	return $im;
}

/** Project placeholder: a browser window with an abstract page layout. */
function seed_project_image( string $title, string $label, string $color, int $variant ) {
	$p  = DAWOOD_PALETTE;
	$im = seed_canvas( $p[ $color ] );
	seed_box( $im, 150, 110, 1430, 880, $p['paper'], 8, 22 );
	imagefilledrectangle( $im, 150, 186, 1430, 194, seed_rgb( $im, $p['ink'] ) );
	foreach ( [ 'coral', 'sun', 'mint' ] as $i => $c ) {
		seed_circle( $im, 200 + $i * 46, 148, 30, $p[ $c ], 5 );
	}
	seed_box( $im, 380, 128, 1000, 168, '#ffffff', 4, 0 );

	// Left: chip + headline + text bars + button.
	seed_box( $im, 210, 240, 210 + 30 + (int) ( strlen( $label ) * 17 ), 290, $p['sun'], 5, 0 );
	seed_text( $im, strtoupper( $label ), 228, 240, 20, 400, $p['ink'] );
	$y = seed_text( $im, $title, 210, 300, 46, 640, $p['ink'], 1.05 );
	$bar = seed_rgb( $im, '#c9c4b8' );
	foreach ( [ 560, 500, 420 ] as $i => $w ) {
		imagefilledrectangle( $im, 210, $y + 34 + $i * 30, 210 + $w, $y + 50 + $i * 30, $bar );
	}
	seed_box( $im, 210, $y + 140, 450, $y + 200, $p['cobalt'], 6, 8 );

	// Right: hero visual, changes per project so the grid doesn't repeat.
	$accent = [ 'cobalt', 'coral', 'mint', 'lilac', 'sky', 'sun' ][ $variant % 6 ];
	seed_box( $im, 900, 250, 1360, 640, $p[ $accent ], 8, 14 );
	if ( 0 === $variant % 3 ) {
		seed_circle( $im, 1130, 445, 220, $p['sun'] );
	} elseif ( 1 === $variant % 3 ) {
		seed_star( $im, 1130, 445, 130, $p['sun'] );
	} else {
		seed_box( $im, 990, 330, 1270, 560, $p['paper'], 6, 10 );
	}

	// Bottom: three cards.
	foreach ( [ 'sun', 'mint', 'lilac' ] as $i => $c ) {
		$x = 210 + $i * 400;
		seed_box( $im, $x, 700, $x + 350, 840, $p['paper'], 6, 10 );
		imagefilledrectangle( $im, $x + 6, 706, $x + 344, 740, seed_rgb( $im, $p[ $c ] ) );
		imagefilledrectangle( $im, $x + 30, 770, $x + 280, 786, $bar );
		imagefilledrectangle( $im, $x + 30, 800, $x + 220, 816, $bar );
	}
	return $im;
}

/** Blog cover: a big title card with a category chip and a sticker. */
function seed_post_image( string $title, string $category, string $color, int $variant ) {
	$p  = DAWOOD_PALETTE;
	$im = seed_canvas( $p[ $color ] );
	seed_box( $im, 140, 160, 1340, 860, $p['paper'], 10, 26 );
	seed_box( $im, 200, 220, 200 + 40 + (int) ( strlen( $category ) * 22 ), 286, $p['ink'], 6, 0 );
	seed_text( $im, strtoupper( $category ), 222, 222, 26, 600, $p['sun'] );
	seed_text( $im, $title, 200, 320, 62, 1040, $p['ink'], 1.08 );
	imagesetthickness( $im, 10 );
	imageline( $im, 200, 800, 520, 800, seed_rgb( $im, $p['cobalt'] ) );
	imagesetthickness( $im, 1 );
	if ( $variant % 2 ) {
		seed_star( $im, 1360, 190, 120, $p['sun'] );
	} else {
		seed_circle( $im, 1350, 200, 210, $p['coral'], 8 );
		seed_text( $im, 'NEW', 1300, 160, 34, 200, $p['ink'] );
	}
	return $im;
}

/** Save a GD image as WebP in uploads and attach it (or reuse an existing attachment). */
function seed_attach( $im, string $slug, string $alt, int $parent = 0 ): int {
	$existing = get_posts(
		[
			'post_type'   => 'attachment',
			'meta_key'    => '_dawood_seed_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $slug, // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$uploads = wp_upload_dir();
	$file    = trailingslashit( $uploads['path'] ) . "dawood-{$slug}.webp";
	if ( $existing ) {
		$file = get_attached_file( $existing[0] );
	}
	imagewebp( $im, $file, 82 );
	imagedestroy( $im );

	if ( $existing ) {
		$id = $existing[0];
	} else {
		$id = wp_insert_attachment(
			[
				'post_mime_type' => 'image/webp',
				'post_title'     => $alt,
				'post_status'    => 'inherit',
			],
			$file,
			$parent
		);
		update_post_meta( $id, '_dawood_seed_image', $slug );
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/* --------------------------------------------------------------------------
 * Helpers
 * ----------------------------------------------------------------------- */

function seed_upsert( string $type, string $slug, array $args ): int {
	$found = get_posts(
		[
			'post_type'   => $type,
			'name'        => $slug,
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
		]
	);
	$args = array_merge(
		[
			'post_type'   => $type,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_author' => 1,
		],
		$args
	);
	if ( $found ) {
		$args['ID'] = $found[0];
	}
	$id = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	return (int) $id;
}

function seed_blocks( array $blocks ): string {
	$out = [];
	foreach ( $blocks as [ $type, $c ] ) {
		switch ( $type ) {
			case 'p':
				$out[] = "<!-- wp:paragraph -->\n<p>{$c}</p>\n<!-- /wp:paragraph -->";
				break;
			case 'h2':
			case 'h3':
				$lvl   = (int) $type[1];
				$attr  = 3 === $lvl ? ' {"level":3}' : '';
				$out[] = "<!-- wp:heading{$attr} -->\n<h{$lvl} class=\"wp-block-heading\">" . esc_html( $c ) . "</h{$lvl}>\n<!-- /wp:heading -->";
				break;
			case 'ul':
			case 'ol':
				$items = implode( "\n\n", array_map( static fn( $li ) => "<!-- wp:list-item -->\n<li>{$li}</li>\n<!-- /wp:list-item -->", $c ) );
				$attr  = 'ol' === $type ? ' {"ordered":true}' : '';
				$out[] = "<!-- wp:list{$attr} -->\n<{$type} class=\"wp-block-list\">{$items}</{$type}>\n<!-- /wp:list -->";
				break;
			case 'code':
				$out[] = "<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>" . esc_html( $c[1] ) . "</code></pre>\n<!-- /wp:code -->";
				break;
			case 'quote':
				$out[] = "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>{$c}</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->";
				break;
		}
	}
	return implode( "\n\n", $out );
}

function seed_term( string $name, string $tax ): int {
	$term = term_exists( $name, $tax );
	if ( ! $term ) {
		$term = wp_insert_term( $name, $tax );
	}
	return (int) ( is_array( $term ) ? $term['term_id'] : $term );
}

/* --------------------------------------------------------------------------
 * 1. Site settings and the author
 * ----------------------------------------------------------------------- */

update_option( 'blogname', 'Dawood Mehmood' );
update_option( 'blogdescription', 'Web engineer & WordPress team lead' );
update_option( 'blog_public', 1 );
update_option( 'timezone_string', 'Asia/Karachi' );
update_option( 'date_format', 'j M Y' );
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );

$admin_id = 1;
wp_update_user(
	[
		'ID'           => $admin_id,
		'display_name' => 'Dawood Mehmood',
		'first_name'   => 'Dawood',
		'last_name'    => 'Mehmood',
		'nickname'     => 'Dawood',
		'description'  => 'Web engineer and WordPress team lead from Lahore. Custom themes, Gutenberg blocks, performance and security.',
	]
);
update_user_meta( $admin_id, 'linkedin', 'https://www.linkedin.com/in/dawood-mehmood-web-dev/' );
seed_log( 'Site settings and author updated.' );

// Sample content from the WordPress install: move to the trash (recoverable).
foreach ( [ [ 'post', 'hello-world' ], [ 'page', 'sample-page' ] ] as [ $t, $s ] ) {
	$p = get_page_by_path( $s, OBJECT, $t );
	if ( $p && 'trash' !== $p->post_status ) {
		wp_trash_post( $p->ID );
		seed_log( "Trashed sample {$t} '{$s}'." );
	}
}

/* --------------------------------------------------------------------------
 * 2. Experience
 * ----------------------------------------------------------------------- */

foreach ( $data['experience'] as $i => $role ) {
	$slug    = sanitize_title( $role['company'] . '-' . $role['title'] );
	$content = "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode(
		"\n\n",
		array_map( static fn( $b ) => "<!-- wp:list-item -->\n<li>" . esc_html( $b ) . "</li>\n<!-- /wp:list-item -->", $role['bullets'] )
	) . "</ul>\n<!-- /wp:list -->";
	$id = seed_upsert(
		'experience',
		$slug,
		[
			'post_title'   => $role['title'],
			'post_content' => $content,
			'menu_order'   => $i,
		]
	);
	update_field( 'company', $role['company'], $id );
	update_field( 'company_url', $role['url'] ?? '', $id );
	update_field( 'location', $role['loc'], $id );
	update_field( 'work_mode', $role['mode'], $id );
	update_field( 'employment_type', $role['type'], $id );
	update_field( 'start_date', $role['start'], $id );
	update_field( 'end_date', $role['end'], $id );
	update_field( 'current', $role['current'] ? 1 : 0, $id );
}
seed_log( count( $data['experience'] ) . ' experience entries.' );

/* --------------------------------------------------------------------------
 * 3. Placeholder projects
 * ----------------------------------------------------------------------- */

foreach ( $data['projects'] as $i => $pr ) {
	$content = seed_blocks(
		[
			[ 'h2', 'The brief' ],
			[ 'p', esc_html( $pr['excerpt'] ) ],
			[ 'h2', 'What I did' ],
			[ 'p', esc_html( $pr['challenge'] ) ],
			[ 'p', '<em>This is a placeholder case study. The real project, screenshots and results will replace it.</em>' ],
		]
	);
	$id = seed_upsert(
		'project',
		$pr['slug'],
		[
			'post_title'   => $pr['title'],
			'post_excerpt' => $pr['excerpt'],
			'post_content' => $content,
			'menu_order'   => $i,
		]
	);
	update_post_meta( $id, '_dawood_placeholder', 1 );
	wp_set_object_terms( $id, [ seed_term( $pr['platform'], 'platform' ) ], 'platform' );
	foreach ( [ 'role', 'client', 'company', 'year', 'stack', 'challenge' ] as $f ) {
		update_field( $f, $pr[ $f ], $id );
	}
	update_field( 'featured', $i < 3 ? 1 : 0, $id );

	$img = seed_attach(
		seed_project_image( $pr['title'], $pr['platform'], $pr['color'], $i ),
		'project-' . $pr['slug'],
		'Placeholder mock-up of the ' . $pr['title'],
		$id
	);
	set_post_thumbnail( $id, $img );
}
seed_log( count( $data['projects'] ) . ' placeholder projects with cover images.' );

/* --------------------------------------------------------------------------
 * 4. Blog posts
 * ----------------------------------------------------------------------- */

foreach ( $data['posts'] as $i => $post ) {
	$id = seed_upsert(
		'post',
		$post['slug'],
		[
			'post_title'    => $post['title'],
			'post_excerpt'  => $post['excerpt'],
			'post_content'  => seed_blocks( $post['blocks'] ),
			'post_date'     => $post['date'],
			'post_category' => [ seed_term( $post['category'], 'category' ) ],
		]
	);
	wp_set_post_tags( $id, $post['tags'] );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $post['excerpt'] );

	$img = seed_attach(
		seed_post_image( $post['title'], $post['category'], $post['color'], $i ),
		'post-' . $post['slug'],
		'Cover for the article "' . $post['title'] . '"',
		$id
	);
	set_post_thumbnail( $id, $img );
}
// The default "Uncategorized" category is no longer used by anything.
seed_log( count( $data['posts'] ) . ' blog posts with covers.' );

/* --------------------------------------------------------------------------
 * 5. Contact form (Contact Form 7)
 * ----------------------------------------------------------------------- */

$form_id = 0;
if ( class_exists( 'WPCF7_ContactForm' ) ) {
	$forms = get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => 'Contact', 'numberposts' => 1, 'fields' => 'ids' ] );
	$cf    = $forms ? WPCF7_ContactForm::get_instance( $forms[0] ) : WPCF7_ContactForm::get_template( [ 'title' => 'Contact' ] );
	$props = $cf->get_properties();

	$props['form'] = implode(
		"\n\n",
		[
			"<label> Your name (required)\n    [text* your-name autocomplete:name] </label>",
			"<label> Email (required)\n    [email* your-email autocomplete:email] </label>",
			"<label> What's it about?\n    [select your-subject \"A job opportunity\" \"A website project\" \"Something else\"] </label>",
			"<label> Message (required)\n    [textarea* your-message] </label>",
			'[submit "Send message"]',
		]
	);
	$props['mail']['subject'] = '[_site_title] [your-subject]: message from [your-name]';
	$props['mail']['body']    = "From: [your-name] <[your-email]>\nSubject: [your-subject]\n\n[your-message]\n\n--\nSent from the contact form on [_site_title] ([_site_url])";
	$props['mail']['additional_headers'] = 'Reply-To: [your-email]';
	$cf->set_properties( $props );
	$form_id = (int) $cf->save();
	seed_log( "Contact form #{$form_id}." );
}

/* --------------------------------------------------------------------------
 * 6. Pages
 * ----------------------------------------------------------------------- */

$pages = [
	'home'    => [
		'title'   => 'Home',
		'content' => '<!-- wp:pattern {"slug":"dawood/home"} /-->',
		'seo'     => [ 'Dawood Mehmood | WordPress Developer & Team Lead', 'Web engineer and WordPress team lead in Lahore. Custom block themes, Gutenberg blocks, Shopify and HubSpot builds that are fast, accessible and secure.' ],
	],
	'about'   => [
		'title'   => 'About',
		'content' => '<!-- wp:pattern {"slug":"dawood/about"} /-->',
		'seo'     => [ 'About & CV | Dawood Mehmood', 'Experience, skills and education of Dawood Mehmood: 4+ years building WordPress, Shopify and HubSpot websites for agencies worldwide.' ],
	],
	'blog'    => [
		'title'   => 'Blog',
		'content' => '',
		'seo'     => [ 'Blog | Dawood Mehmood', 'Practical articles on WordPress block themes, Core Web Vitals, accessibility and security, from real client builds.' ],
	],
	'contact' => [
		'title'   => 'Contact',
		'content' => '',
		'seo'     => [ 'Contact | Dawood Mehmood', 'Get in touch with Dawood Mehmood about a WordPress project, a remote contract or a full-time role.' ],
	],
];

$pages['contact']['content'] = <<<HTML
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead">Hiring, planning a website, or stuck with a slow or hacked WordPress site? Tell me about it.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-squares"} -->
<ul class="wp-block-list is-style-squares"><!-- wp:list-item -->
<li>Email: <a href="mailto:dawoodmehmood8150@gmail.com">dawoodmehmood8150@gmail.com</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>LinkedIn: <a href="https://www.linkedin.com/in/dawood-mehmood-web-dev/">dawood-mehmood-web-dev</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Based in Lahore, Pakistan (UTC+5). Working remotely worldwide, open to relocating to Europe.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-tile","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tile"><!-- wp:heading -->
<h2 class="wp-block-heading">Send a message</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[contact-form-7 id="{$form_id}" title="Contact"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
HTML;

$page_ids = [];
foreach ( $pages as $slug => $pg ) {
	$args = [ 'post_title' => $pg['title'] ];
	if ( '' !== $pg['content'] ) {
		$args['post_content'] = $pg['content'];
	}
	$page_ids[ $slug ] = seed_upsert( 'page', $slug, $args );
	update_post_meta( $page_ids[ $slug ], '_yoast_wpseo_title', $pg['seo'][0] );
	update_post_meta( $page_ids[ $slug ], '_yoast_wpseo_metadesc', $pg['seo'][1] );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page_ids['home'] );
update_option( 'page_for_posts', $page_ids['blog'] );
seed_log( 'Pages: ' . implode( ', ', array_keys( $page_ids ) ) . '.' );

/* --------------------------------------------------------------------------
 * 7. Yoast SEO (free): person schema, description templates, thin archives off
 * ----------------------------------------------------------------------- */

$titles = (array) get_option( 'wpseo_titles', [] );
$titles = array_merge(
	$titles,
	[
		'company_or_person'           => 'person',
		'company_or_person_user_id'   => $admin_id,
		'website_name'                => 'Dawood Mehmood',
		'alternate_website_name'      => 'dawooddev',
		'separator'                   => 'sc-pipe',
		'metadesc-post'               => '%%excerpt%%',
		'metadesc-project'            => '%%excerpt%%',
		'title-ptarchive-project'     => 'Work | Dawood Mehmood',
		'metadesc-ptarchive-project'  => 'Selected WordPress, Shopify and HubSpot projects by Dawood Mehmood, built for agencies and clients in the US, UK, Canada and the Middle East.',
		'metadesc-tax-platform'       => 'Projects by Dawood Mehmood built on %%term_title%%.',
		'metadesc-tax-category'       => 'Articles about %%term_title%% by Dawood Mehmood.',
		'noindex-tax-post_tag'        => true,
		'disable-author'              => true,
		'disable-date'                => true,
		'disable-attachment'          => true,
	]
);
update_option( 'wpseo_titles', $titles );

$social                       = (array) get_option( 'wpseo_social', [] );
$social['other_social_urls']  = [ 'https://www.linkedin.com/in/dawood-mehmood-web-dev/' ];
update_option( 'wpseo_social', $social );
seed_log( 'Yoast SEO configured (person schema, meta description templates).' );

/* --------------------------------------------------------------------------
 * 8. Theme icon for iOS (PNG; browsers use the SVG favicon)
 * ----------------------------------------------------------------------- */

$icon = imagecreatetruecolor( 180, 180 );
imagefilledrectangle( $icon, 0, 0, 180, 180, seed_rgb( $icon, DAWOOD_PALETTE['cobalt'] ) );
imagesetthickness( $icon, 1 );
imagefilledellipse( $icon, 74, 104, 74, 74, seed_rgb( $icon, '#ffffff' ) );
imagefilledellipse( $icon, 74, 104, 34, 34, seed_rgb( $icon, DAWOOD_PALETTE['cobalt'] ) );
imagefilledrectangle( $icon, 101, 40, 121, 141, seed_rgb( $icon, '#ffffff' ) );
imagefilledrectangle( $icon, 130, 122, 149, 141, seed_rgb( $icon, DAWOOD_PALETTE['sun'] ) );
imagepng( $icon, get_theme_file_path( 'assets/brand/apple-touch-icon.png' ) );
imagedestroy( $icon );

flush_rewrite_rules( false );
WP_CLI::success( 'Seed complete.' );
