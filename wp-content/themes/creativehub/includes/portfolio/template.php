<?php
/**
 * Portfolio Template / Single page update
 *
 */

class Portfolio_Template {

	public static function setup() {
		add_action('pre_get_posts', [__CLASS__, 'register_singular_actions']);
		add_action('pre_get_posts', [__CLASS__, 'register_archive_actions']);
	}

	/**
	 * Project Archive Page
	 */
	public static function register_archive_actions(WP_Query $query) {
		if (!is_admin() && $query->is_main_query()) {

			// Ensure the query is for the 'portfolio' archive page
			if ($query->is_post_type_archive('portfolio') || $query->is_tax('portfolio_category')) {
				add_action('before_archive_loop', [__CLASS__, 'inject_archive_header']);
				add_action('before_archive_loop', [__CLASS__, 'inject_archive_filter']);
				add_action('the_archive_post', [__CLASS__, 'archive_item']);
				add_action('after_archive_loop', [__CLASS__, 'archive_pagination']);
			}
		}
	}

	/**
	 * Project Archive Banner
	 */
	public static function inject_archive_header(): void {
		$selected_hero_banner = get_option('portfolio_archive_banner');
		if ($selected_hero_banner) {
			$post = get_post($selected_hero_banner);
			if ($post && $post->post_type === 'wp_block') {
				echo apply_filters('the_content', $post->post_content);
			}
		}
	}

	/**
	 * Archive Filter
	 */
	public static function inject_archive_filter(): void {
		get_template_part('parts/portfolio', 'archive-filter');
	}

	/**
	 * project Card
	 */
	public static function archive_item(): void {
		global $post;
		echo self::project_card($post);
	}

	/**
	 * Project Archive Pagination
	 */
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

	/**
	 * Project Single Page
	 */
	public static function register_singular_actions(): void {
		// Check if it's a singular 'portfolio' post
		if (!is_singular('portfolio')) {
			return;
		}

		add_action('before_post_content', [__CLASS__, 'inject_portfolio_detail_contents']);
		add_action('after_post_content', [__CLASS__, 'related_projects']);
	}

	/**
	 * Portfolio Content and Sidebar
	 */
	public static function inject_portfolio_detail_contents() : void {
		global $post;

		if (!$post) {
			return; // Exit if no post is available
		}

		$block_content = apply_filters('the_content', $post->post_content);
		echo $block_content;
	}

	/**
	 * Related Projects
	 */
	public static function related_projects() {
		get_template_part('parts/portfolio', 'related-projects');
	}

	/**
	 * Project Template Card
	 */
	public static function project_card($postid) {
		$thumbnail = get_the_post_thumbnail($postid, '[200, 200]');
		$title     = get_the_title($postid);
		$type      = get_field('portfolio_project_type', $postid);
		$permalink = get_permalink($postid);
		?>
		<div class="project-container">
			<?php if ($thumbnail) : ?>
				<?php echo $thumbnail; ?>
			<?php endif; ?>
			<div class="project-card-content">
				<h5><?php echo esc_html($title); ?></h5>
				<?php if ($type) : ?>
				<p ><?php echo esc_html($type); ?></p>
				<?php endif; ?>
			</div>
			<a class="wp-block-button-fill" href="<?php echo esc_url($permalink); ?>">View Project</a>
		</div>
		<?php
	}

}

add_action('after_setup_theme', ['Portfolio_Template', 'setup']);
