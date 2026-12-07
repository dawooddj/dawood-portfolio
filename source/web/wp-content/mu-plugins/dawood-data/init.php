<?php
/**
 * Dawood Data: the site's content model, kept apart from the theme.
 *
 * - src/PostTypes.php: Projects and Experience post types + the Platform taxonomy.
 * - src/Fields.php:    SCF local JSON (field groups live in acf-json/ and are versioned).
 * - src/Options.php:   the "Site settings" options page.
 * - src/Leads.php:     contact form messages → n8n webhook (only if DAWOOD_LEADS_WEBHOOK is set).
 *
 * @package Dawood\Data
 */

namespace Dawood\Data;

defined( 'ABSPATH' ) || exit;

const DIR = __DIR__;

require_once DIR . '/src/PostTypes.php';
require_once DIR . '/src/Fields.php';
require_once DIR . '/src/Options.php';
require_once DIR . '/src/Leads.php';
