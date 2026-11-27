<?php
/**
 * Plugin Name: Dawood MU loader
 * Description: Loads Secure Custom Fields and the dawood-data content model. WordPress only auto-loads top-level files in mu-plugins/, so folders are required here.
 * Version: 1.0.0
 * Author: Dawood Mehmood
 *
 * @package Dawood
 */

defined( 'ABSPATH' ) || exit;

// Secure Custom Fields (free, WordPress.org). Installed by Composer into mu-plugins/ so it can't be deactivated.
$dawood_scf = __DIR__ . '/secure-custom-fields/secure-custom-fields.php';

if ( is_file( $dawood_scf ) ) {
	require_once $dawood_scf;
}

unset( $dawood_scf );

require_once __DIR__ . '/dawood-data/init.php';
