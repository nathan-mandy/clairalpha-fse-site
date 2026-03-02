<?php
/**
 * Career Single page update
 *
 */

class Career_Template {

	public static function setup() {
		add_action('pre_get_posts', [__CLASS__, 'register_singular_actions']);
	}

	public static function register_singular_actions(): void {
		// Check if it's a singular 'career' post
		if (!is_singular('career')) {
			return;
		}

		add_action('before_post_content', [__CLASS__, 'inject_career_content']);
		add_action('after_post_content', [__CLASS__, 'related_jobs']);
	}

	/**
	 * Career Content and Sidebar
	 */
	public static function inject_career_content(): void {
		get_template_part('parts/career', 'hero-banner');
		echo '<div class="career-container alignwide">';
		get_template_part('parts/career', 'sidebar');
		echo '<div class="career-main-content">';
		self::inject_career_detail_contents();
		echo '</div></div>';
	}

	/**
	 * Related jobs
	 */
	public static function related_jobs() {
		self::career_popup_form();
		get_template_part('parts/career', 'related-jobs');
	}

	/**
	 * Popup Form
	 */
	public static function career_popup_form() {
		global $post;
		$selected_job_post_id = get_option('related_job_popup');
		if (!empty($selected_job_post_id)) {
			$popup_post = get_post($selected_job_post_id);
			if ($popup_post && $popup_post->post_type === 'wp_block') {
				echo apply_filters('the_content', $popup_post->post_content);
			}
		}
	}

	/**
	 * Job Template Card
	 */
	public static function job_card($postid) {
		$thumbnail = get_the_post_thumbnail($postid, [100, 100]);
		$title = get_the_title($postid);
		$permalink = get_permalink($postid);
		?>
		<div class="job-container">
			<?php if ($thumbnail) : ?>
				<?php echo $thumbnail; ?>
			<?php endif; ?>
			<h5><?php echo esc_html($title); ?></h5>
			<div class="wp-block-buttons is-layout-flex" style="margin: 0;">
				<div class="wp-block-button is-style-text">
					<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($permalink); ?>">Read More</a>
				</div>
			</div>
		</div>
		<?php
	}

	public static function inject_career_detail_contents() : void {
		global $post;

		if (!$post) {
			return; // Exit if no post is available
		}

		$block_content = apply_filters('the_content', $post->post_content);
		echo $block_content;
	}

}

add_action('after_setup_theme', ['Career_Template', 'setup']);
