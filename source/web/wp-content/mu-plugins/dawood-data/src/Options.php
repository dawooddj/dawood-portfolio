<?php
/**
 * "Site settings" options page: contact details, CV files and headline stats.
 * Read in templates with get_field( 'email', 'option' ).
 *
 * @package Dawood\Data
 */

namespace Dawood\Data;

defined( 'ABSPATH' ) || exit;

add_action(
	'acf/init',
	static function (): void {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}

		acf_add_options_page(
			[
				'page_title' => __( 'Site settings', 'dawood' ),
				'menu_title' => __( 'Site settings', 'dawood' ),
				'menu_slug'  => 'dawood-site-settings',
				'capability' => 'manage_options',
				'icon_url'   => 'dashicons-id',
				'position'   => 59,
				'redirect'   => false,
			]
		);
	}
);
