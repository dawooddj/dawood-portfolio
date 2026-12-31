<?php
/**
 * Front-end and editor assets built by Vite.
 *
 * - `npm run dev`: Vite writes ui/hot, and assets load from the dev server (with live reload).
 * - `npm run build`: assets load from ui/ via ui/.vite/manifest.json.
 *
 * @package Dawood
 */

namespace Dawood\Assets;

defined( 'ABSPATH' ) || exit;

const ENTRY_MAIN   = 'ui-dev/scripts/main.js';
const ENTRY_EDITOR = 'ui-dev/scss/editor.scss';

// Built CSS up to this size (bytes, uncompressed) is inlined on the front end.
const INLINE_CSS_MAX = 60000;

/**
 * Dev-server origin when `npm run dev` is running (never in production).
 */
function hot_url(): ?string {
	$file = get_theme_file_path( 'ui/hot' );

	if ( 'production' === wp_get_environment_type() || ! is_file( $file ) ) {
		return null;
	}

	return untrailingslashit( trim( (string) file_get_contents( $file ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
}

/**
 * Parsed Vite manifest (empty array before the first build).
 */
function manifest(): array {
	static $manifest = null;

	if ( null === $manifest ) {
		$file     = get_theme_file_path( 'ui/.vite/manifest.json' );
		$manifest = is_file( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : []; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	return $manifest;
}

/**
 * Built files for an entry, relative to the theme root.
 *
 * @return array{js: ?string, css: string[]}
 */
function entry_files( string $entry ): array {
	$chunk = manifest()[ $entry ] ?? null;

	if ( ! $chunk ) {
		return [ 'js' => null, 'css' => [] ];
	}

	// Only plain files in ui/assets/: CSS is inlined with file_get_contents(), so a tampered
	// manifest must not be able to point at ../wp-config.php or any other file.
	$safe = static fn( $file, string $ext ): bool => is_string( $file )
		&& 1 === preg_match( '#^assets/[A-Za-z0-9_.-]+\.' . $ext . '$#', $file )
		&& ! str_contains( $file, '..' );

	$file   = $chunk['file'] ?? '';
	$is_css = $safe( $file, 'css' );
	$css    = array_map(
		static fn( $f ) => 'ui/' . $f,
		array_values( array_filter( (array) ( $chunk['css'] ?? [] ), static fn( $f ) => $safe( $f, 'css' ) ) )
	);

	if ( $is_css ) {
		array_unshift( $css, 'ui/' . $file );
	}

	return [
		'js'  => ! $is_css && $safe( $file, 'js' ) ? 'ui/' . $file : null,
		'css' => $css,
	];
}

/**
 * Runs before anything paints: marks JS as available, so the CSS can hide animated items
 * (ui-dev/scss/core/_animations.scss). Fail-safe: if the animation script hasn't
 * reported `anim-ready` within 4 s (blocked, slow or broken JS), show everything.
 */
add_action(
	'wp_head',
	static function (): void {
		wp_print_inline_script_tag(
			"document.documentElement.classList.add('js');" .
			"setTimeout(function(){var c=document.documentElement.classList;if(!c.contains('anim-ready')){c.add('anim-off');}},4000);"
		);
	},
	1
);

/**
 * Front end.
 */
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$hot = hot_url();

		if ( $hot ) {
			wp_enqueue_script_module( 'dawood-vite-client', $hot . '/@vite/client', [], null );
			wp_enqueue_script_module( 'dawood-main', $hot . '/' . ENTRY_MAIN, [], null );
			return;
		}

		$files = entry_files( ENTRY_MAIN );

		// Inlined in <head>: the built CSS is ~5 KB gzipped, so a separate render-blocking
		// request costs more (an extra round trip before first paint) than it saves in
		// caching. The CSS has no relative url()s, so inlining is safe. If it ever grows
		// past INLINE_CSS_MAX, it falls back to a normal <link>.
		foreach ( $files['css'] as $index => $css ) {
			$handle = 'dawood-main' . ( $index ? '-' . $index : '' );
			$path   = get_theme_file_path( $css );
			$size   = is_readable( $path ) ? (int) filesize( $path ) : PHP_INT_MAX;

			if ( $size <= INLINE_CSS_MAX ) {
				wp_register_style( $handle, false, [], null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
				wp_enqueue_style( $handle );
				wp_add_inline_style( $handle, (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			} else {
				wp_enqueue_style( $handle, get_theme_file_uri( $css ), [], null );
			}
		}

		if ( $files['js'] ) {
			wp_enqueue_script_module( 'dawood-main', get_theme_file_uri( $files['js'] ), [], null );
		}
	}
);

/**
 * Block editor (iframe): the built front-end CSS plus editor-only tweaks.
 * Run `npm run build` (or `npm run dev`, which builds first) to refresh them.
 */
add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'editor-styles' );

		$styles = array_merge( entry_files( ENTRY_MAIN )['css'], entry_files( ENTRY_EDITOR )['css'] );

		if ( $styles ) {
			add_editor_style( $styles );
		}
	}
);
