<?php
namespace Mandy\Skeletor\Event;
use \WP_Query;
use \Event_Card;

class Event_Template {
    const POST_PER_PAGE = 6;
	public static function setup() {
        add_action('pre_get_posts', [__CLASS__, 'register_archive_actions']);
        add_action('wp', [__CLASS__, 'register_singular_actions']);
        add_action('wp_enqueue_scripts', [ __CLASS__, 'enqueue_event_load_more_assets']);
		add_action('wp_ajax_pagination_posts', [__CLASS__, 'pagination_posts_ajax_handler']);
		add_action('wp_ajax_nopriv_pagination_posts', [__CLASS__, 'pagination_posts_ajax_handler']);
    }

	public static function register_archive_actions(WP_Query $query): void {

		if ( is_admin() || !$query->is_main_query() || !( $query->is_post_type_archive('events') || $query->is_tax('event_category')) ) {
            return;
        }

		if ($query->is_post_type_archive('events') || $query->is_tax('event_category')) {
            add_action('before_archive_loop', [__CLASS__, 'inject_archive_header']);
            add_action('before_archive_loop', [__CLASS__, 'inject_archive_filter']);
            add_action('the_archive_post', [__CLASS__, 'archive_item']);
            add_action('after_archive_loop', [__CLASS__, 'archive_pagination']);
		}
    }

    public static function enqueue_event_load_more_assets() {

        if ( ! is_post_type_archive('events') ) {
            return;
        }

        wp_enqueue_script(
            'pagination-post',
            get_stylesheet_directory_uri() . '/src/scripts/pagination-post.js',
            ['jquery'],
            filemtime( get_stylesheet_directory() . '/src/scripts/pagination-post.js' ),
            true
        );

        wp_localize_script(
            'pagination-post', // MUST match handle above
            'pagination_post_param',
            [
                'ajax_url'  => admin_url('admin-ajax.php'),
                'nonce'     => wp_create_nonce('pagination_post_nonce'),
                'post_type' => 'events'
            ]
        );
    }

	public static function inject_archive_header(): void {
		if (!is_tax('event_category')) {
			$selected_hero_banner = get_option('event_header_options');
			if ($selected_hero_banner) {
				$post = get_post($selected_hero_banner);
				if ($post && $post->post_type === 'wp_block') {
					echo apply_filters('the_content', $post->post_content);
				}
			}
		} else {
			get_template_part('parts/events', 'hero-banner');
		}
	}

	public static function inject_archive_filter(): void {
		get_template_part('parts/events', 'archive-filter');
	}

	public static function archive_item(): void {
		global $post;
		echo Event_Card::render(['events' => $post]);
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

	public static function register_singular_actions(): void {

        if ( !is_singular('events') ) {
        return;
    }

        add_action('before_post_content', [__CLASS__, 'inject_post_hero']);
        add_action('after_post_content', [__CLASS__, 'inject_post_footer']);
    }


	public static function inject_post_hero(): void {
		get_template_part('parts/events', 'detail-hero');
		$class = !has_post_thumbnail() ? ' has-no-thumbnail' : '';
		echo '<div class="post-content' . $class . '">';
		self::get_post_featured_image();
		echo '<div class="post-content-container">';
		echo '<div class="blog-content-wrapper">';
		self::inject_post_detail_contents();
		echo '</div>';
		echo '<div class="blog-sidebar-widgets">';
		get_template_part('parts/events', 'categories-list');
		get_template_part('parts/events', 'recent-posts');
		get_template_part('parts/events', 'related-blogs');
		echo '</div>';
	}

    public static function render_inner_nav() {
		global $post;
		$sidebar_links = [];
	
		$data = self::build_anchor_list($post);
		if ($data) {
			$links = array_filter($data, function($item) {
				return !$item['is_sub_link'];
			});

			$links = array_values($links);
			$sidebar_links = array_map(function($item) {
				return [
					'sidebar_link' => $item,
				];
			}, $links);
		}

		if ($sidebar_links && is_array($sidebar_links)) {
			$sidebar_links = array_filter($sidebar_links, function($item) {
				if (!$item || !isset($item['sidebar_link']) || !is_array($item['sidebar_link'])) {
					return false;
				}

				return true;
			});

			$sidebar_links = array_map(function($item) {
				return $item['sidebar_link'];
			}, $sidebar_links);
		}

		error_log(json_encode($sidebar_links));

		if (!$sidebar_links) {
			return;
		}
		?>
		<section class="<?php printf('%s__post-inner-nav', Skeletor_Blog_Posts::SLUG); ?> post-inner-nav">
			<nav class="post-inner-nav-menu">
				<p class="h6 post-inner-nav-heading"><?php echo __('In This Article'); ?></p>
				<?php //<div class="post-inner-nav-menu-active-section"></div> ?>
				<span class="post-inner-nav-toggle" aria-role="presentation"></span>
				<ol class="post-inner-nav-menu-items">
					<?php
					foreach ($sidebar_links as $sidebar_link) {
						if (isset($sidebar_link['target']) && !empty($sidebar_link['target'])) {
							$target_attr = ' target="_blank"';
						} else {
							$target_attr = '';
						}
						?>
						<li class="post-inner-nav-menu-item"><a href="<?php echo $sidebar_link['url']; ?>"<?php echo $target_attr; ?> class="post-inner-nav-menu-link"><?php echo $sidebar_link['title']; ?></a></li>
						<?php
					}
					?>
				</ol>
			</nav>
		</section>
	<?php
	}

    public static function render_filter($cpt = 'events') { 
		$selected_current_term = [];

		$queried_object = get_queried_object();
		if (is_object($queried_object) && isset($queried_object->term_id)) {
			$selected_current_term[] = (int) $queried_object->term_id;
		}
		?>
		<div class="post-filter">
			<form id="ajax-search-form" class="archive-search-form" method="get">
				<div class="search-wrapper">
					<input
						type="search"
						name="sq"
						placeholder="Search"
						aria-label="Search posts"
						value="<?php echo esc_attr(get_search_query()); ?>"
					/>
					<button type="submit" aria-label="Submit search">
						<span class="search-icon"><img src="<?php echo get_stylesheet_directory_uri() . '/images/search.svg'?>" /></span>
					</button>
				</div>
			</form>

			<div class="category-filter">
				<button type="button" class="filter-toggle" aria-expanded="false">
				Categories
				<span class="arrow"><img src="<?php echo get_stylesheet_directory_uri() . '/images/chevron-down.svg'?>" /></span>
				</button>

				<ul class="custom-post-categories">
				<?php
				global $resource_ids;

				$args = [
					'taxonomy'   => 'event_category',
					'hide_empty' => true,
				];

				if ( !empty($resource_ids) ) {
					//$args['include'] = $resource_ids;
				}

				$terms = get_terms($args);

				if (!empty($terms) && !is_wp_error($terms)) :
					foreach ($terms as $term) : 
					$is_checked = in_array($term->term_id, $selected_current_term) ? 'checked' : '';
					?>
					<li>
						<label>
						<input class="category-checkbox" 
							type="checkbox" name="category[]" 
							value="<?php echo esc_attr($term->term_id); ?>"
							<?php echo $is_checked; ?>
						>
						<span><?php echo esc_html($term->name); ?></span>
						</label>
					</li>
				<?php endforeach; endif; ?>
				</ul>
			</div>
		</div>
	<?php
	}
	public static function render_selected_filter($search = '', $term_ids = []) {
		$term_names = [];
		foreach ((array)$term_ids as $term_id) {
			$term = get_term($term_id);
			if (!is_wp_error($term)) $term_names[] = $term->name;
		}

		if (empty($search) && empty($term_names)) {
			return;
		}
		?>
		<div class="selected-filter-wrapper">
			<div class="selected-filter">
				<ul>
					<?php if (!empty($search)) : ?>
						<li class="filter-category-name">Search: <strong><?php echo esc_html($search); ?></strong></li>
					<?php endif; ?>
					<?php foreach ($term_names as $name) : ?>
						<li class="filter-category-name"><?php echo esc_html($name); ?></li>
					<?php endforeach; ?>
					<button class="clear-filter" role="button" tabindex="0">
						Clear
					</button>
				</ul>
			</div>
		</div>
		<?php
	}

	public static function pagination_posts_ajax_handler() {
		check_ajax_referer('pagination_post_nonce', 'nonce');

		$paged     = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;
		$search    = sanitize_text_field($_POST['search'] ?? '');
		$term_ids  = array_map('intval', $_POST['categories'] ?? []);
		$post_type = sanitize_text_field($_POST['post_type'] ?? 'post');

		$args = [
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'paged'          => $paged,
			'posts_per_page' => self::POST_PER_PAGE,
			's'              => $search,
		];

		if (!empty($term_ids)) {
			$args['tax_query'] = [[
				'taxonomy' => 'event_category',
				'field'    => 'term_id',
				'terms'    => $term_ids,
				'operator' => 'IN',
			]];
		}

		$query = new WP_Query($args);

		ob_start();
		if ($query->have_posts()) {
			while ($query->have_posts()) {
				$query->the_post();
				echo Event_Card::render(['events' => get_post()]);
			}
		} else {
			echo '<p class="no-posts">No posts found.</p>';
		}
		wp_reset_postdata();
		$posts_html = ob_get_clean();

		ob_start();
		self::render_ajax_pagination($query, $paged);
		$pagination_html = ob_get_clean();

		ob_start();
		self::render_selected_filter($search, $term_ids);
		$selected_filter_html = ob_get_clean();

		wp_send_json_success([
			'posts'           => $posts_html,
			'pagination'      => $pagination_html,
			'selected_filter' => $selected_filter_html,
			'max_pages'       => $query->max_num_pages,
		]);
	}

	public static function render_ajax_pagination(WP_Query $query, $paged = 1): void {
		if ($query->max_num_pages <= 1) return;

		$next_page = $paged + 1;

		if ($next_page <= $query->max_num_pages) {
			echo '<div class="archive-pagination wp-block-button">';
			echo '<button class="load-more-posts wp-block-button__link wp-element-button" data-next-page="' . esc_attr($next_page) . '">Load More Events</button>';
			echo '</div>';
		}
	}


	public static function build_anchor_list($post = null) {
		$leftside_anchor_nav = '';
		$get_title = self::vtlblog_get_sidebar_title();
		if (isset($get_title[0])) {
			$leftside_anchor_nav = self::make_left_sidebar_nav($get_title[0]);
		}
	}

	public static function vtlblog_get_sidebar_title() {
		$content = get_the_content();
		preg_match_all( '@<h2.*?>(.*?)<\/h2>@', $content, $title );
		return $title;
	}

	public static function make_left_sidebar_nav($titles) {
		$html = '';
		if ($titles) {
			$html = '<span class="anchor-nav-heading">Table of contents</span>';	
			foreach ($titles as $title) {
				$title = strip_tags($title);
				$title = trim($title);
				
				if (empty($title)) {
					continue;
				}

				$slug = sanitize_title($title);
				$slug = self::slugify($slug);

				$html .= '<div class="sidebar-menu-item"><a href="#' . $slug . '" class="anchor-menu-link">' . $title . '</a></div>';
			}
		}
		echo $html;
	}

	public static function slugify($text){
		$text = preg_replace('~[^\pL\d]+~u', '-', $text);
		$text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
		$text = preg_replace('~[^-\w]+~', '', $text);
		$text = trim($text, '-');
		$text = preg_replace('~-+~', '-', $text);
		$text = strtolower($text);

		if (empty($text)) {
		return 'n-a';
		}
		return $text;
	}

	public static function inject_post_detail_contents() : void {
		global $post;

		if (!$post) {
			return;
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
		get_template_part('parts/events', 'post-navigation');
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

add_action('after_setup_theme', ['\Mandy\Skeletor\Event\Event_Template', 'setup']);
