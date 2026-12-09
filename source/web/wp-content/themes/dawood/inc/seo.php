<?php
/**
 * Search: richer Person schema for name searches ("Dawood Mehmood").
 *
 * Yoast free outputs a Person node with a name, image and sameAs links. These filters
 * add the facts Google uses to tell this Dawood Mehmood apart from others: job title,
 * employer, education, location and skills. They must match the CV and About page.
 * The About page is marked up as a ProfilePage about that Person.
 *
 * @package Dawood
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wpseo_schema_person',
	static function ( array $data ): array {
		$data['jobTitle']      = 'Web Developer (WordPress & Front-End)';
		$data['alternateName'] = [ 'dawooddev', 'Dawood Mehmood Web Developer' ];
		$data['worksFor']      = [
			[
				'@type' => 'Organization',
				'name'  => 'Rex Technologies',
				'url'   => 'https://www.rextech.pk/',
			],
		];
		$data['alumniOf']      = [
			'@type' => 'CollegeOrUniversity',
			'name'  => 'Khwaja Fareed University of Engineering and Information Technology',
		];
		$data['address']       = [
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Lahore',
			'addressCountry'  => 'PK',
		];
		$data['nationality']   = [
			'@type' => 'Country',
			'name'  => 'Pakistan',
		];
		$data['knowsAbout']    = [
			'WordPress',
			'Custom WordPress themes',
			'Elementor Pro',
			'Gutenberg blocks',
			'WooCommerce',
			'Shopify',
			'HubSpot CMS',
			'Webflow',
			'WPBakery',
			'Divi',
			'Front-end development',
			'HTML',
			'CSS',
			'Sass',
			'JavaScript',
			'Tailwind CSS',
			'React',
			'Next.js',
			'Figma to code',
			'Web accessibility',
			'Core Web Vitals',
			'AI-assisted development',
		];
		$data['url']           = home_url( '/' );
		// Profiles that are the same person: links them in Google's knowledge graph.
		$data['sameAs']        = array_values(
			array_unique(
				array_merge(
					(array) ( $data['sameAs'] ?? [] ),
					[
						'https://www.linkedin.com/in/dawood-mehmood-web-dev/',
						'https://github.com/dawooddj',
					]
				)
			)
		);
		return $data;
	}
);

// About page = the profile page for the Person.
add_filter(
	'wpseo_schema_webpage',
	static function ( array $data, $context = null ): array {
		if ( is_page( 'about' ) && ! empty( $context->site_represents_reference ) ) {
			$data['@type']      = [ 'WebPage', 'ProfilePage' ];
			$data['mainEntity'] = $context->site_represents_reference;
		}
		return $data;
	},
	10,
	2
);
