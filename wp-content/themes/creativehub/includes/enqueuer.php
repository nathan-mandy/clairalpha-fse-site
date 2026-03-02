<?php

namespace ChildTheme;

class Enqueuer
{

	public static function setup()
	{
		add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_scripts'], PHP_INT_MAX);
		add_action('admin_enqueue_scripts', [__CLASS__, 'admin_enqueue_scripts'], PHP_INT_MAX);
		add_action('enqueue_block_editor_assets', [__CLASS__, 'enqueue_scripts'], PHP_INT_MAX);
		add_filter('get_custom_logo',  [__CLASS__, 'disable_custom_logo_dimensions'], 10, 3);
		add_shortcode( 'qb_year', [__CLASS__, 'current_year_shortcode'] );
		add_filter('wpseo_metabox_prio', [__CLASS__, 'yoasttobottom']);

		//Wait until init so that it loads AFTER the base skeletor styles
		add_action('init', function () {
			add_editor_style(['build/main.css']);
		});
	}

	/**
	 * Showing the current year
	 */
	public static function current_year_shortcode() {
		$year = date('Y');
		return $year;
	}

	// Move Yoast to bottom
	public static function yoasttobottom() {
		return 'low';
	}

	public static function enqueue_scripts()
	{
		// Enque website font family
		wp_enqueue_style('Manrope-font', 'https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
		wp_enqueue_style('Poppins-font', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

		// Modaal POPUP
		wp_enqueue_script('modaal-js', 'https://cdn.jsdelivr.net/npm/modaal@0.4.4/dist/js/modaal.min.js', array('jquery'), '0.4.4', true);
		wp_enqueue_style('modaal-css', 'https://cdn.jsdelivr.net/npm/modaal@0.4.4/dist/css/modaal.min.css', array(), '0.4.4', 'all');

		// Swiper JS
		wp_enqueue_script('custom-swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array('jquery'), '0.4.5', true);
		wp_enqueue_style('custom-swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '0.4.5', 'all');

		$child_theme_build_path = sprintf('%s/build', get_stylesheet_directory());
		$child_theme_build_url = sprintf('%s/build', get_stylesheet_directory_uri());

		$asset = require_once(sprintf('%s/main.asset.php', $child_theme_build_path));
		if (!$asset) {
			return;
		}

		wp_enqueue_script(
			'quick_build',
			sprintf('%s/main.js', $child_theme_build_url),
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_enqueue_style(
			'quick_build',
			sprintf('%s/main.css', $child_theme_build_url),
			[],
			filemtime(sprintf('%s/main.css', $child_theme_build_path))
		);
	}

	public static function admin_enqueue_scripts()
	{
		$child_theme_build_path = sprintf('%s/build', get_stylesheet_directory());
		$child_theme_build_url = sprintf('%s/build', get_stylesheet_directory_uri());

		$admin_asset = require_once(sprintf('%s/admin.asset.php', $child_theme_build_path));
		if (!$admin_asset) {
			return;
		}

		wp_enqueue_script(
			'child_theme_admin',
			sprintf('%s/admin.js', $child_theme_build_url),
			$admin_asset['dependencies'],
			$admin_asset['version'],
			true
		);

		wp_enqueue_style(
			'child_theme_admin',
			sprintf('%s/admin.css', $child_theme_build_url),
			[],
			filemtime(sprintf('%s/admin.css', $child_theme_build_path))
		);
	}

	public static function disable_custom_logo_dimensions($html) {
		$html = preg_replace('/(width|height)="[0-9]*"\s/', "", $html);
		return $html;
	}
}

add_action('after_setup_theme', ['ChildTheme\Enqueuer', 'setup']);
