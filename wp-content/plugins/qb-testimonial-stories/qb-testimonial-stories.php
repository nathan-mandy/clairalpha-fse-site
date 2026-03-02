<?php
namespace Vital;
/*
Plugin Name: Testimonial Slider - Quick Build
Text Domain: qb-testimonial-stories
Domain Path: /languages
Plugin URI: https://quickbuildwebsite.com/
Description: This plugin lets you display the testimonial stories on front and backend.
Version: 0.0.1
Author: Quick Build
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Author URI: https://quickbuildwebsite.com/
*/

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

if (!class_exists('\Vital\Testimonial_stories')) {
	class Testimonial_stories {
		/**
		 * @var string
		 */
		const SLUG = 'vital-ics';

		/**
		 * @var string
		 */
		const OPTION_PREFIX = 'vital_ics_';

		/**
		 * @var string
		 */
		const ASSET_ID = 'vital-ics';

		/**
		 * The sincle instance of the class.
		 *
		 * @var object
		 * @access private
		 * @since 0.1.0
		 */
		private static $instance;

		/**
		 * google analytics settings.
		 *
		 * @var array
		 * @access public
		 * @since 0.1.0
		 */
		public static $settings = [];

		/**
		 * The main plugin file
		 *
		 * @var string
		 * @access public
		 * @since 0.1.0
		 */
		public $file;

		public static function instance() {
			if (!isset(self::$instance) || !(self::$instance instanceof Testimonial_stories)) {
				self::$instance = new Testimonial_stories;
			}

			return self::$instance;
		}

		public function __construct() {
			$this->file = plugin_dir_path(__FILE__);
			$this->_add_handlers();
			$this->_add_includes();

			register_activation_hook(__FILE__, [__CLASS__, 'plugin_activated']);
			register_deactivation_hook(__FILE__, [__CLASS__, 'plugin_deactivated']);
		}

		/**
		 * performs any necessary actions upon activation of this plugin
		 *
		 * @return void
		 */
		public static function plugin_activated() {
			//flush_rewrite_rules();
		}

		/**
		 * performs any necessary actions upon activation of this plugin
		 *
		 * @return void
		 */
		public static function plugin_deactivated() {
			//flush_rewrite_rules();
		}

		/**
		 * attaches any necessary action or filter handlers
		 *
		 * @return void
		 */
		protected function _add_handlers() {

			add_action(
				'enqueue_block_editor_assets',
				[__CLASS__, 'enqueue_block_editor_assets']
			);

			add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_frontend_assets'], PHP_INT_MAX);
		}

		public static function enqueue_block_editor_assets() {
			$asset = include 'build/index.asset.php';

			wp_enqueue_script(
				'qb-testimonial-stories',
				plugins_url('build/index.js', __FILE__),
				$asset['dependencies'],
				$asset['version'],
				true
			);
		}

		public static function enqueue_frontend_assets() {
			$frontend_asset = include 'build/frontend.asset.php';

			if (get_option( Testimonial_stories::OPTION_PREFIX . 'ics_frontend_css_js') == 'on') {
				// Enqueue the script
				wp_enqueue_script(
					'qb-testimonial-stories-script',
					plugins_url('build/frontend.js', __FILE__),
					$frontend_asset['dependencies'],
					$frontend_asset['version'],
					true
				);

				//Enqueue style
				wp_enqueue_style(
					'qb-testimonial-stories-style',
					plugins_url('build/style-index.css', __FILE__),
					[],
					filemtime(plugin_dir_path(__FILE__) . 'build/style-index.css')
				);
			}

			// Localize the script before enqueueing
			$scripts = ['qb-testimonial-stories-script'];
			foreach ($scripts as $script) {
				wp_localize_script($script, 'icsExportData', array(
					'ajax_url' => admin_url('admin-ajax.php'),
					'nonce'    => wp_create_nonce('download_ics_nonce_action'),
				));
			}

		}

		/**
		 * pull in all the necessary class files from the plugin
		 *
		 * @return void
		 */
		protected function _add_includes() {

			//admin
			require_once($this->file . 'includes/class-register-block.php');
		}
	}

	Testimonial_stories::instance();
}
