<?php
namespace Mandy\Skeletor\Blog;
use \WP_Query;
use \Post_Card;

class Template {

	public static function setup() {
		add_action('pre_get_posts', [__CLASS__, 'register_singular_actions']);
		add_action('pre_get_posts', [__CLASS__, 'register_archive_actions']);
	}

	public static function register_archive_actions(WP_Query $query) {
		if (!is_admin() && $query->is_main_query()) {

			if ($query->is_search()) {
				$query->set('post_type', 'post');
			}

			if ($query->is_home() || $query->is_category() || $query->is_search()) {
				add_action('before_archive_loop', [__CLASS__, 'inject_archive_header']);
				add_action('before_archive_loop', [__CLASS__, 'inject_archive_filter']);
				add_action('the_archive_post', [__CLASS__, 'archive_item']);
				add_action('after_archive_loop', [__CLASS__, 'archive_pagination']);
			}
		}
	}

	public static function inject_archive_header(): void {
		if (!is_category() && !is_search()) {
			$selected_hero_banner = get_option('custom_header_options');
			if ($selected_hero_banner) {
				$post = get_post($selected_hero_banner);
				if ($post && $post->post_type === 'wp_block') {
					echo apply_filters('the_content', $post->post_content);
				}
			}
		} else {
			get_template_part('parts/blog', 'hero-banner');
		}
	}

	public static function inject_archive_filter(): void {
		get_template_part('parts/blog', 'archive-filter');
	}

	public static function archive_item(): void {
		global $post;
		echo Post_Card::render(['post' => $post]);
	}

	public static function archive_pagination(): void {
		global $wp_query;

		$big = 999999999;
		$current_page = max(1, get_query_var('paged'));
		$total_pages = $wp_query->max_num_pages;

		$pagination_links = paginate_links(array(
			'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
			'format' => '?paged=%#%',
			'current' => $current_page,
			'total' => $total_pages,
			'prev_text' => __('Prev'),
			'next_text' => __('Next'),
			'before_page_number' => '<span class="screen-reader-text">' . __('Page ') . '</span>',
			'type' => 'array',
		));

		if ($pagination_links) {
			echo '<nav class="archive-pagination">';
			// First Page link
			if ($current_page > 1) {
				echo '<a class="first-page" href="' . esc_url(get_pagenum_link(1)) . '">' . __('First') . '</a>';
			}
			// Pagination links
			foreach ($pagination_links as $link) {
				echo $link;
			}
			// Last Page link
			if ($current_page < $total_pages) {
				echo '<a class="last-page" href="' . esc_url(get_pagenum_link($total_pages)) . '">' . __('Last') . '</a>';
			}
			echo '</nav>';
		}
	}

	public static function register_singular_actions(WP_Query $query): void {

		if (is_admin() || !$query->is_main_query() || !$query->is_singular) {
			return;
		}

		/* standard posts don't show a post type?!? */
		$post_type = $query->get('post_type');
		if (is_page() || $post_type && $post_type !== 'post') {
			return;
		}

		add_action('before_post_content', [__CLASS__, 'inject_post_hero']);
		add_action('after_post_content', [__CLASS__, 'inject_post_footer']);
	}

	public static function inject_post_hero(): void {
		get_template_part('parts/blog', 'detail-hero');
		$class = !has_post_thumbnail() ? ' has-no-thumbnail' : '';
		echo '<div class="post-content' . $class . '">';
		self::get_post_featured_image();
		echo '<div class="post-content-container">';
		echo '<div class="blog-content-wrapper">';
		self::inject_post_detail_contents();
		echo '</div>';
		echo '<div class="blog-sidebar-widgets">';
		get_template_part('parts/blog', 'categories-list');
		get_template_part('parts/blog', 'recent-posts');
		get_template_part('parts/blog', 'related-blogs');
		echo '</div>';
	}

	public static function inject_post_detail_contents() : void {
		global $post;

		if (!$post) {
			return; // Exit if no post is available
		}

		$block_content = apply_filters('the_content', $post->post_content);
		echo $block_content;
	}

	public static function get_reading_time() : int {
		$content = get_the_content();
		$word_count = str_word_count(strip_tags($content));
		$reading_time = ceil($word_count / 200);
		return $reading_time;
	}

	public static function inject_post_footer(): void {
		echo '</div>';
		self::get_post_tags();
		self::get_autho_bio();
		self::get_prev_next_post();
		echo '</div>';
	}

	public static function get_post_tags(): void {
		$post_tags = get_the_tags();
		if ($post_tags) {
			echo '<div class="post-tags"><h4>Tags:</h4><ul>';
			foreach ($post_tags as $tag) {
				echo '<li>' . esc_html($tag->name) . '</li>';
			}
			echo '</ul></div>';
		}
	}

	public static function get_autho_bio(): void {
		get_template_part('parts/author', 'bio');
	}

	public static function get_prev_next_post(): void {
		get_template_part('parts/blog', 'post-navigation');
	}

	public static function get_post_featured_image() {
		$post_id = get_the_ID();
		$featured_img = get_the_post_thumbnail( $post_id, 'large' );
		printf(
			'<div class="banner-image-wrapper has-text-align-center"><div class="image-wrapper">%s</div></div>',
			$featured_img,
		);
	}

}

add_action('after_setup_theme', ['\Mandy\Skeletor\Blog\Template', 'setup']);
