<?php
/**
 * Theme setup: supports, pattern category and block styles.
 *
 * @package Dawood
 */

namespace Dawood\Setup;

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		load_theme_textdomain( 'dawood', get_theme_file_path( 'languages' ) );

		// Only our own patterns appear in the inserter, not the WordPress.org ones.
		remove_theme_support( 'core-block-patterns' );
	}
);

add_filter( 'should_load_remote_block_patterns', '__return_false' );

add_action(
	'init',
	static function (): void {
		register_block_pattern_category( 'dawood', [ 'label' => __( 'Dawood', 'dawood' ) ] );

		// Styles for core blocks. The CSS is in ui-dev/scss/core/_block-styles.scss.
		// Surfaces re-theme the colour roles of everything inside (ui-dev/scss/core/_surfaces.scss).
		$styles = [
			'core/group'     => [
				'tile'            => __( 'Tile (border + hard shadow)', 'dawood' ),
				'card'            => __( 'Card', 'dawood' ),
				'surface-subtle'  => __( 'Surface: Subtle', 'dawood' ),
				'surface-inverse' => __( 'Surface: Inverse', 'dawood' ),
				'surface-accent'  => __( 'Surface: Accent', 'dawood' ),
			],
			'core/heading'   => [ 'eyebrow' => __( 'Eyebrow', 'dawood' ) ],
			'core/paragraph' => [
				'eyebrow' => __( 'Eyebrow', 'dawood' ),
				'lead'    => __( 'Lead', 'dawood' ),
				'sticker' => __( 'Sticker', 'dawood' ),
			],
			'core/image'     => [ 'framed' => __( 'Framed (border + hard shadow)', 'dawood' ) ],
			'core/list'      => [ 'squares' => __( 'Square bullets', 'dawood' ) ],
		];

		foreach ( $styles as $block => $variations ) {
			foreach ( $variations as $name => $label ) {
				register_block_style( $block, [ 'name' => $name, 'label' => $label ] );
			}
		}
	}
);

/**
 * Header links are custom URLs (/work/, /blog/…), which core doesn't mark as current.
 * Exact match → aria-current="page"; inside a section (a single project under /work/)
 * or a platform filter → the "is-section" class only, as aria-current must name the exact page.
 */
add_filter(
	'render_block_core/navigation-link',
	static function ( string $html, array $block ): string {
		$url = $block['attrs']['url'] ?? '';
		if ( '' === $url || str_contains( $html, 'aria-current' ) ) {
			return $html;
		}

		$link_path = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		$here      = trailingslashit( (string) wp_parse_url( add_query_arg( [] ), PHP_URL_PATH ) );

		if ( $link_path === $here ) {
			return preg_replace( '/<a /', '<a aria-current="page" ', $html, 1 );
		}

		$in_section = ( '/work/' === $link_path && ( is_singular( 'project' ) || is_tax( 'platform' ) ) )
			|| ( '/blog/' === $link_path && ( is_singular( 'post' ) || is_category() || is_tag() ) );

		return $in_section ? preg_replace( '/<a class="/', '<a class="is-section ', $html, 1 ) : $html;
	},
	10,
	2
);
