<?php
/**
 * Custom blocks: every folder in blocks/ that has a block.json.
 *
 * The blocks are SCF (ACF-compatible) blocks: block.json carries an "acf" key and
 * a render.php template. Their field groups live in the dawood-data mu-plugin
 * (acf-json/), so the content model stays separate from the presentation.
 * The blocks' CSS is bundled into the main stylesheet (ui-dev/scss/_blocks.scss).
 *
 * @package Dawood
 */

namespace Dawood\Blocks;

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function (): void {
		// SCF missing (e.g. its folder was not deployed): skip, so the site doesn't fatal.
		if ( ! function_exists( 'get_field' ) ) {
			return;
		}

		foreach ( glob( get_theme_file_path( 'blocks/*/block.json' ) ) ?: [] as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
);

add_filter(
	'block_categories_all',
	static function ( array $categories ): array {
		array_unshift(
			$categories,
			[
				'slug'  => 'dawood',
				'title' => __( 'Dawood', 'dawood' ),
				'icon'  => null,
			]
		);

		return $categories;
	}
);
