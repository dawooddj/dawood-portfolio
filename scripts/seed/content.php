<?php
/**
 * Seed data for the local site (scripts/seed-content.php).
 *
 * Experience: identical to the CV (Dawood Mehmood CV 2026): same titles, dates and
 * bullets. Change both together (decisions in CONTENT.md §3).
 * Projects: the real showcase (projects.php), with mock-ups from scripts/mockups.
 *
 * @package Dawood
 */

return [
	'experience' => [
		[
			'title'   => 'Custom WordPress Developer',
			'company' => 'Radstone Group',
			'url'     => 'https://www.radstonegroup.com/',
			'loc'     => 'Lahore, via Rex Technologies',
			'mode'    => 'remote',
			'type'    => '', // placement within the Rex Technologies job
			'start'   => '20251101',
			'end'     => '20261230',
			'current' => false,
			'bullets' => [
				'Built and maintained custom WordPress websites for Radstone Group and its portfolio companies, including Warburg Pincus Europe.',
				'Oversaw ongoing maintenance across multiple live client sites.',
				'Selected projects: radstonegroup.com, europe.warburgpincus.com.',
			],
		],
		[
			'title'   => 'Team Lead & CMS Developer',
			'company' => 'Rex Technologies',
			'url'     => 'https://www.rextech.pk/',
			'loc'     => 'Lahore',
			'mode'    => 'onsite',
			'type'    => 'full-time',
			'start'   => '20250701',
			'end'     => '20261230',
			'current' => false,
			'bullets' => [
				'Joined building Elementor-based client websites and progressed into a team lead role for in-house projects.',
				'Led and coordinated a team of developers, managed client communication end to end, and developed custom WordPress themes using PHP, ACF and Elementor.',
				'Recovered hacked websites, removed malware, and managed hosting environments and server configurations.',
				'Performed site recovery, security hardening and performance optimisation.',
				'Used Git for version control across all development work.',
				'Worked with the team on front-end UI for Next.js projects.',
				'Delivered projects for international clients across the US, the UK and the Middle East.',
			],
		],
		[
			'title'   => 'CMS Developer',
			'company' => 'DevDimension',
			'url'     => 'https://devdimensions.com/',
			'loc'     => 'Lahore',
			'mode'    => 'onsite',
			'type'    => 'full-time',
			'start'   => '20241101',
			'end'     => '20250731',
			'current' => false,
			'bullets' => [
				'Converted Figma designs into pixel-perfect custom WordPress websites using Elementor and custom HTML, CSS, JavaScript and PHP.',
				'Developed a HubSpot CMS website and a Squarespace website for clients.',
				'Implemented Advanced Custom Fields (ACF) for flexible content management.',
				'Built WooCommerce and Shopify e-commerce stores with an optimised user experience.',
				'Selected projects: vircho.com, revero.com, hawaiisnorkeler.com, netcrawler.ca, mypersonalrecruiter.com.',
			],
		],
		[
			'title'   => 'WordPress Developer',
			'company' => 'CMU Nerds',
			'url'     => 'https://cmunerds.com/',
			'loc'     => 'US company, Texas',
			'mode'    => 'remote',
			'type'    => 'full-time',
			'start'   => '20231115',
			'end'     => '20241031',
			'current' => false,
			'bullets' => [
				'Built mobile-optimised layouts using HTML, CSS, Tailwind, Bootstrap, JavaScript and PHP.',
				'Converted Figma designs into WordPress with Elementor or custom HTML and CSS.',
				'Customised themes and plugins, resolving back-end issues.',
				'Implemented Advanced Custom Fields (ACF) for content management.',
				'Developed WooCommerce and Shopify stores with a focus on user experience.',
				'Recovered hacked sites, removed malware, and managed hosting and server setups.',
				'Built HubSpot landing pages and performed on-page SEO optimisation.',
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
				'Designed and developed responsive websites using WordPress and Elementor.',
				'Built WooCommerce sites and customised themes.',
				'Used Bootstrap 5, Tailwind CSS and React (Material UI) for interactive interfaces.',
				'Transformed Figma designs into functional web templates.',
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
				'Design work, website content updates, WooCommerce, Elementor page builder and WPBakery.',
			],
		],
	],

	// Real showcase projects, see projects.php.
	'projects' => require __DIR__ . '/projects.php',

	'posts' => require __DIR__ . '/posts.php',
];
