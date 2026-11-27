<?php
/**
 * SCF local JSON: field groups are loaded from and saved to dawood-data/acf-json/.
 *
 * Edit a field group in the admin (locally), and SCF writes the JSON file here. Commit it.
 * On another machine, open Custom Fields → Field Groups and click "Sync" if it's offered.
 *
 * @package Dawood\Data
 */

namespace Dawood\Data;

defined( 'ABSPATH' ) || exit;

add_filter(
	'acf/settings/load_json',
	static function ( array $paths ): array {
		$paths[] = DIR . '/acf-json';
		return $paths;
	}
);

add_filter(
	'acf/settings/save_json',
	static fn (): string => DIR . '/acf-json'
);
