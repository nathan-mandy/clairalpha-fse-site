<?php
/*
 * Plugin Name:           QB - Customize Palette
 * Plugin URI:            https://github.com/mandytechnologies/skeletor-customize-palette
 * Description:           Customizer interface for the Skeletor Abstract Palette
 * Version:               1.0.9
 * Requires PHP:          7.0
 * Requires at least:     6.1.0
 * Tested up to:          6.8.2
 * Author:                Quick Build
 * Author URI:            https://www.quickbuildwebsite.com/
 * License:               GPLv2 or later
 * License URI:           https://www.gnu.org/licenses/
 * Text Domain:           qb-customize-palette
 * 
*/

namespace Skeletor;

defined('ABSPATH') || exit;

define('SKELETOR_CUSTOM_PALETTE_VERSION', '1.0.9');

require_once(__DIR__ . '/class--customize-variable-color-control.php');
require_once(__DIR__ . '/class--palette-customizer.php');

require 'plugin-update-checker/plugin-update-checker.php';

$update_checker = \Puc_v4_Factory::buildUpdateChecker(
	'https://github.com/mandytechnologies/skeletor-customize-palette',
	__FILE__,
	'skeletor-customize-palette'
);

require_once( 'includes/class-plugin.php' );