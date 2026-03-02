<?php
namespace Vital\Testimonial_stories;

if (! defined('ABSPATH')) {
	exit;
}

if (!class_exists('\Vital\Testimonial_stories\Register_Block')) :
	/**
	 * Class Register_Block
	 */
	class Register_Block {

		public static function setup() {
			add_action( 'init', [__CLASS__, 'init_render_Testimonial_stories_block'] );
		}

		/**
		 * Registers the block using the metadata loaded from the `block.json` file.
		 * Behind the scenes, it registers also all assets so they can be enqueued
		 * through the block editor in the corresponding context.
		 *
		 * @see https://developer.wordpress.org/reference/functions/register_block_type/
		 */
		public static function init_render_Testimonial_stories_block() {
			$plugin_root = plugin_dir_path( __FILE__ );

			$build_directory = $plugin_root . '../build/';
			register_block_type(
				$build_directory,
				array(
					'render_callback' => [__CLASS__, 'render_callback_Testimonial_stories_block'],
				)
			);
		}

		/**
		 * Renders the block on server.
		 *
		 * @param array $attributes The block attributes.
		 *
		 * @return string Returns the block content.
		 */
		public static function render_callback_Testimonial_stories_block( $attributes, $content ) {
			global $post;

			// Extract attributes with defaults
			$slidesPerView   = $attributes['qbt_slidesPerView']  ?? 1;
			$autoplayDelay   = $attributes['qbt_autoplayDelay']  ?? 3000;
			$autoplay        = $attributes['qbt_autoplay']       ?? false;
			$hasNavigation   = $attributes['qbt_hasNavigation']  ?? false;
			$hasPagination   = $attributes['qbt_hasPagination']  ?? false;
			$centeredSlides  = $attributes['qbt_centeredSlides'] ?? false;
			$pauseOnMouse    = $attributes['qbt_pauseOnMouseEnter'] ?? false;
			$OverflowVisible = $attributes['qbt_hasOverflowVisible'] ?? false;
			$equalheight     = $attributes['qbt_verticalAlign'] ?? false; // Equal Height
			$slideLoop       = $attributes['qbt_loop'] ?? false;
			$advancedSetting = $attributes['qbt_advancedSettings'] ?? '';

			$query = new \WP_Query([
				'post_type'      => 'vtl_testimonial',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			]);

			ob_start();

			if ( $query->have_posts() ) {
				?>
				<div class="wp-block-qbt-custom-swiper wp-block-group alignfull autoheight-slides stretch-content-height has-slide-align-stretch"
					data-slides-per-view="<?php echo esc_attr($slidesPerView); ?>"
					data-autoplay-delay="<?php echo esc_attr($autoplayDelay); ?>"
					data-autoplay="<?php echo esc_attr($autoplay ? 'true' : 'false'); ?>"
					data-has-navigation="<?php echo esc_attr($hasNavigation ? 'true' : 'false'); ?>"
					data-has-pagination="<?php echo esc_attr($hasPagination ? 'true' : 'false'); ?>"
					data-has-centered-slides="<?php echo esc_attr($centeredSlides ? 'true' : 'false'); ?>"
					data-pause-on-mouse-enter="<?php echo esc_attr($pauseOnMouse ? 'true' : 'false'); ?>"
					data-hasoverflowvisible="<?php echo esc_attr($OverflowVisible ? 'true' : 'false'); ?>"
					data-equalheight="<?php echo esc_attr($equalheight ? 'true' : 'false'); ?>"
					data-slideLoop="<?php echo esc_attr($slideLoop ? 'true' : 'false'); ?>"
					data-advanced-settings="<?php echo esc_attr($advancedSetting); ?>"
				>
					<div class="swiper qbt-testimonial-review">
						<div class="swiper-wrapper">
							<?php
							while ( $query->have_posts() ) {
								$query->the_post();
								self::register_testimonial_card(get_the_ID());
							}
							?>
						</div>
						<?php if ($hasPagination): ?>
							<div class="swiper-pagination"></div>
						<?php endif; ?>
						<?php if ($hasNavigation): ?>
							<div class="swiper-button-prev"></div>
							<div class="swiper-button-next"></div>
						<?php endif; ?>
					</div>
				</div>
				<?php
			} else {
				echo '<p>No testimonials found.</p>';
			}

			wp_reset_postdata();
			return ob_get_clean();
		}

		/**
		 * Event Card display function
		 */
		public static function register_testimonial_card($postid) {
			?>
			<div class="swiper-slide">
				<div class="testimonial-card">
					<div class="testimonial-review-count">
						<?php
							$review_count = esc_html(get_field( 'review_count', $postid ));
							$rating = intval($review_count);
						?>
						<div class="testimonial-stars">
							<?php
								for ( $i = 0; $i < 5; $i++ ) {
									echo '<span class="fa fa-star star' . ($i < $rating ? '' : ' empty') . '"></span>';
								}
							?>
						</div>
					</div>
					<div class="testimonial-content">
						<p><?php echo wp_kses_post( get_the_content($postid) ); ?></p>
					</div>
					<div class="testimonial-logo">
						<?php
						if ( has_post_thumbnail() ) {
							$thumbnail_url = get_the_post_thumbnail_url( $postid, 'full' );
							echo '<img src="' . esc_url( $thumbnail_url ) . '" alt="' . get_the_title() . '" />';
						}
						?>
						<div class="testimonial-logo-content">
							<h6 class="testimonial-title"><?php echo esc_html(get_the_title($postid)); ?></h6>
							<p class="author-name">
								<?php echo esc_html ( get_field('name', $postid) );?>
							</p>
							<p class="author-title">
								<?php echo esc_html ( get_field('title', $postid) );?>
							</p>
							<p class="author-company">
								<?php echo esc_html ( get_field('company', $postid) );?>
							</p>
						</div>
					</div>
				</div>
			</div>
			<?php
		}

		public static function get_block_classes() {
			$wrapper_attributes = get_block_wrapper_attributes();

			// Extract only class names
			preg_match('/class="([^"]+)"/', $wrapper_attributes, $matches);

			return isset($matches[1]) ? $matches[1] : '';
		}

		public static function check_if_meta_field($string) {
			// Regular expression to match placeholders like {event_start_date}
			$pattern = '/^\{([a-zA-Z0-9_]+)\}$/';

			if (preg_match($pattern, $string)) {
				return preg_replace($pattern, '$1', $string);;
			} else {
				return false;
			}
		}
	}

	Register_Block::setup();
endif;
