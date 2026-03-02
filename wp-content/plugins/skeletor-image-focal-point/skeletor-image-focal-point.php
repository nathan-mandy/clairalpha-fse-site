<?php
namespace Mandy;

/*
 * Plugin Name:           QB - Image Focal Point
 * Plugin URI:            https://github.com/mandytechnologies/skeletor-image-focal-point
 * Description:           This plugin enables focal point for the images.
 * Version:               1.0.1
 * Requires PHP:          7.0
 * Requires at least:     6.1.0
 * Tested up to:          6.8.2
 * Author:                Quick Build
 * Author URI:            https://www.quickbuildwebsite.com/
 * License:               GPLv2 or later
 * License URI:           https://www.gnu.org/licenses/
 * Text Domain:           qb-image-focal-point
 * 
*/

// Exit if accessed directly
if (! defined('ABSPATH')) {
	exit;
}

class SkeletorImageFocalPoint {
	public static function setup() {
		add_filter('enqueue_block_editor_assets', [__CLASS__, 'enqueue_block_editor_assets']);
	}

	public static function enqueue_block_editor_assets() {
		wp_enqueue_script(
			'skeletor-image-focal-point',
			plugin_dir_url(__FILE__) . '/build/index.js',
			[],
			filemtime(__DIR__ . '/build/index.js'),
			true
		);
	}
}


add_action('after_setup_theme', ['\\Mandy\\SkeletorImageFocalPoint', 'setup']);

define('MANDY_IMAGE_FOCAL_POINT_VERSION', '`1.0.1');

require 'plugin-update-checker/plugin-update-checker.php';

$update_checker = \Puc_v4_Factory::buildUpdateChecker(
	'https://github.com/mandytechnologies/skeletor-image-focal-point',
	__FILE__,
	'skeletor-image-focal-point'
);

require_once( 'includes/class-plugin.php' );
