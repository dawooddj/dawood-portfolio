<?php
/**
 * Design showcase: concept homepages in other visual styles.
 *
 * Each demo is a stand-alone HTML page in designs/<slug>/ (its own CSS and JS, no theme
 * styles), served at /designs/<slug>/ and kept out of search results. The index lives on
 * the "Designs" page through the dawood/designs pattern. Delete this file, its require
 * line in functions.php and the designs/ folder to remove the whole showcase.
 *
 * @package Dawood
 */

namespace Dawood\Designs;

defined( 'ABSPATH' ) || exit;

/**
 * The demos, in index order. A demo shows as "In progress" until its folder has an index.html.
 *
 * @return array<string, array{type: string, style: string, name: string, summary: string}>
 */
function all(): array {
	return [
		'saas'        => [
			'type'    => 'SaaS landing page',
			'style'   => 'Gradient · bento grid',
			'name'    => 'Pulseboard',
			'summary' => 'Product analytics for small SaaS teams, with staggered reveals on scroll.',
		],
		'fashion'     => [
			'type'    => 'Fashion e-commerce',
			'style'   => 'Minimal · card grid',
			'name'    => 'Halden',
			'summary' => 'Minimal fashion store with a product card grid, image wipes and hover quick-add.',
		],
		'restaurant'  => [
			'type'    => 'Restaurant',
			'style'   => 'Dark elegant · parallax',
			'name'    => 'Vesperine',
			'summary' => 'Candlelit tasting-menu restaurant with dark gold elegance, full-screen sections and parallax.',
		],
		'real-estate' => [
			'type'    => 'Real estate',
			'style'   => 'Clean · split screen',
			'name'    => 'Alder & Stone',
			'summary' => 'Coastal real estate site with split screens, large photos and slide-up reveals.',
		],
		'fitness'     => [
			'type'    => 'Fitness / gym',
			'style'   => 'Bold sport · marquee',
			'name'    => 'Hardline',
			'summary' => 'Gym homepage with huge type, neon marquees, a class timetable and memberships.',
		],
		'agency'      => [
			'type'    => 'Creative agency',
			'style'   => 'Big type · asymmetric',
			'name'    => 'Morrow Vale',
			'summary' => 'Editorial studio homepage with giant type, asymmetric case studies and a custom cursor.',
		],
		'clinic'      => [
			'type'    => 'Medical clinic',
			'style'   => 'Soft light · Z-pattern',
			'name'    => 'Meadowcare',
			'summary' => 'Calm family clinic with alternating Z-pattern rows, an appointment form and gentle fade-ins.',
		],
		'travel'      => [
			'type'    => 'Travel / hotel',
			'style'   => 'Full-screen photo · horizontal scroll',
			'name'    => 'Azuline',
			'summary' => 'Boutique resort collection with full-screen photos and a horizontal destination scroll.',
		],
		'dashboard'   => [
			'type'    => 'Dashboard / web app',
			'style'   => 'Glassmorphism · cards and charts',
			'name'    => 'Tallywing',
			'summary' => 'Warm glassmorphism finance dashboard with animated charts, tooltips and skeleton loading.',
		],
	];
}

/**
 * Whether a demo has been built.
 *
 * @param string $slug Demo slug.
 */
function is_built( string $slug ): bool {
	return is_file( get_theme_file_path( "designs/{$slug}/index.html" ) );
}

/**
 * The index grid: same cards as the Work page. Unbuilt demos show without a link.
 */
function grid(): string {
	$html = '';

	foreach ( all() as $slug => $d ) {
		$built   = is_built( $slug );
		$preview = get_theme_file_path( "assets/designs/{$slug}.webp" );
		$title   = $built ? $d['name'] . ': ' . $d['type'] : $d['type'];

		$html .= '<li class="' . ( $built ? 'is-built' : 'is-planned' ) . '">';
		$html .= '<figure class="wp-block-post-featured-image">';

		if ( $built && is_file( $preview ) ) {
			$html .= sprintf(
				'<img src="%s" alt="" width="1200" height="750" loading="lazy" decoding="async" style="aspect-ratio:16/10">',
				esc_url( get_theme_file_uri( "assets/designs/{$slug}.webp" ) )
			);
		} else {
			$html .= '<span class="placeholder" style="aspect-ratio:16/10">' . esc_html( $d['style'] ) . '</span>';
		}

		$html .= '</figure>';
		$html .= '<div class="wp-block-post-terms"><span>' . esc_html( $d['style'] ) . '</span>' . ( $built ? '' : '<span>In progress</span>' ) . '</div>';
		$html .= $built
			? sprintf( '<h2 class="wp-block-post-title"><a href="%s">%s</a></h2>', esc_url( home_url( "/designs/{$slug}/" ) ), esc_html( $title ) )
			: '<h2 class="wp-block-post-title">' . esc_html( $title ) . '</h2>';
		$html .= '<div class="wp-block-post-excerpt"><p>' . esc_html( $d['summary'] ) . '</p></div>';
		$html .= '</li>';
	}

	return '<ul class="wp-block-post-template is-layout-grid designs-grid alignwide">' . $html . '</ul>';
}

// Serve /designs/<slug>/ straight from the demo's folder, before WordPress looks for a page.
add_action(
	'parse_request',
	static function ( \WP $wp ): void {
		if ( ! preg_match( '#^designs/([a-z0-9-]+)$#', $wp->request, $m ) || ! isset( all()[ $m[1] ] ) || ! is_built( $m[1] ) ) {
			return;
		}

		$file = get_theme_file_path( "designs/{$m[1]}/index.html" );
		$html = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.

		status_header( 200 );
		header( 'Content-Type: text/html; charset=utf-8' );
		header( 'X-Robots-Tag: noindex, follow' ); // Concept pages for made-up businesses stay out of search results.
		echo str_replace( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted theme file.
			[ '{{base}}', '{{v}}' ],
			[ get_theme_file_uri( "designs/{$m[1]}" ), (string) filemtime( $file ) ],
			$html
		);
		exit;
	}
);
