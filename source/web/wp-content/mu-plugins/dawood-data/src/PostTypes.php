<?php
/**
 * Custom post types and taxonomies.
 *
 * These are registered in PHP rather than SCF JSON: they're versioned either way, and
 * the PHP is easier to review.
 *
 * @package Dawood\Data
 */

namespace Dawood\Data;

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function (): void {
		// Registered before the project type: its rewrite rules must come first, or
		// /work/platform/{term}/ is read as an attachment of a project named "platform".
		register_taxonomy(
			'platform',
			[ 'project' ],
			[
				'labels'            => [
					'name'          => __( 'Platforms', 'dawood' ),
					'singular_name' => __( 'Platform', 'dawood' ),
					'add_new_item'  => __( 'Add new platform', 'dawood' ),
				],
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => [ 'slug' => 'work/platform', 'with_front' => false ],
			]
		);

		register_post_type(
			'project',
			[
				'labels'        => [
					'name'          => __( 'Projects', 'dawood' ),
					'singular_name' => __( 'Project', 'dawood' ),
					'add_new_item'  => __( 'Add new project', 'dawood' ),
					'edit_item'     => __( 'Edit project', 'dawood' ),
					'all_items'     => __( 'All projects', 'dawood' ),
					'search_items'  => __( 'Search projects', 'dawood' ),
				],
				'public'        => true,
				'has_archive'   => 'work',
				'rewrite'       => [ 'slug' => 'work', 'with_front' => false ],
				'menu_icon'     => 'dashicons-portfolio',
				'menu_position' => 5,
				'show_in_rest'  => true,
				'supports'      => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes', 'custom-fields' ],
			]
		);

		// Timeline entries. Not public: they are shown through blocks, not as single pages.
		register_post_type(
			'experience',
			[
				'labels'              => [
					'name'          => __( 'Experience', 'dawood' ),
					'singular_name' => __( 'Experience', 'dawood' ),
					'add_new_item'  => __( 'Add new role', 'dawood' ),
					'edit_item'     => __( 'Edit role', 'dawood' ),
					'all_items'     => __( 'All roles', 'dawood' ),
				],
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-businessman',
				'menu_position'       => 6,
				'supports'            => [ 'title', 'editor', 'page-attributes', 'revisions' ],
			]
		);
	}
);
