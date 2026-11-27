<?php
/**
 * Seed data for the local site (scripts/seed-content.php).
 *
 * Experience: titles follow the latest CV, dates follow the official letters
 * (decision 2026-11-26; dates may still be corrected later, see CONTENT.md §3).
 * Projects: the real showcase (projects.php), with mock-ups from scripts/mockups.
 *
 * @package Dawood
 */

return [
	'experience' => [
		[
			'title'   => 'Custom WordPress Developer',
			'company' => 'Radstone Group',
			'url'     => 'https://radstonegroup.com/',
			'loc'     => 'via Rex Technologies',
			'mode'    => 'remote',
			'type'    => 'full-time',
			'start'   => '20251101',
			'end'     => '',
			'current' => true,
			'bullets' => [
				'Dedicated developer for Radstone Group and its portfolio companies, placed by Rex Technologies.',
				'Build, maintain and manage custom-coded WordPress sites, with ongoing maintenance across several live sites.',
			],
		],
		[
			'title'   => 'Team Lead & CMS Developer',
			'company' => 'Rex Technologies',
			'loc'     => 'Lahore',
			'mode'    => '',
			'type'    => 'full-time',
			'start'   => '20250701',
			'end'     => '',
			'current' => true,
			'bullets' => [
				'Started on Elementor client sites and moved up to team lead.',
				'Lead a developer team and handle client communication end to end for clients in the US, UK and Middle East.',
				'Build custom themes (PHP, ACF, Elementor), recover hacked sites, remove malware, harden security, tune performance and manage hosting.',
			],
		],
		[
			'title'   => 'CMS Developer',
			'company' => 'DevDimension',
			'loc'     => 'Lahore',
			'mode'    => '',
			'type'    => 'full-time',
			'start'   => '20241101',
			'end'     => '20250701',
			'current' => false,
			'bullets' => [
				'Turned Figma designs into pixel-perfect WordPress builds with Elementor and custom HTML, CSS, JavaScript and PHP.',
				'Built HubSpot CMS and Squarespace sites, ACF setups, and WooCommerce and Shopify stores.',
			],
		],
		[
			'title'   => 'WordPress Developer',
			'company' => 'CMUNerds',
			'loc'     => 'Texas, United States',
			'mode'    => 'remote',
			'type'    => 'full-time',
			'start'   => '20231115',
			'end'     => '20241031',
			'current' => false,
			'bullets' => [
				'Built mobile-first layouts (HTML, CSS, Tailwind, Bootstrap, JavaScript, PHP) and turned Figma designs into WordPress.',
				'Customised themes and plugins with ACF, built WooCommerce and Shopify stores and HubSpot landing pages.',
				'Recovered hacked sites and handled on-page SEO.',
			],
		],
		[
			'title'   => 'WordPress Developer',
			'company' => 'Digixvalley',
			'loc'     => 'Lahore',
			'mode'    => 'onsite',
			'type'    => 'full-time',
			'start'   => '20220801',
			'end'     => '20231111',
			'current' => false,
			'bullets' => [
				'Built responsive WordPress and Elementor sites and WooCommerce stores.',
				'Made interactive interfaces with Bootstrap 5, Tailwind and React (Material UI), and turned Figma designs into templates.',
			],
		],
		[
			'title'   => 'WordPress Intern',
			'company' => 'OOP Technologies',
			'loc'     => 'Lahore',
			'mode'    => 'onsite',
			'type'    => 'internship',
			'start'   => '20220601',
			'end'     => '20220831',
			'current' => false,
			'bullets' => [
				'PHP and WordPress internship: content updates, WooCommerce, Elementor and WP Bakery.',
			],
		],
	],

	// Real showcase projects, see projects.php.
	'projects' => require __DIR__ . '/projects.php',

	'posts' => require __DIR__ . '/posts.php',
];
