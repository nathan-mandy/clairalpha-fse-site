<?php
global $post;

$class = !has_post_thumbnail() ? ' has-no-thumbnail' : '';

$terms = get_the_terms($post->ID, 'event_category');
$primary_term = (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;
?>

<section class="wp-block-group alignfull detail-banner">
	<div class="event-detail-hero wp-block-group alignfull<?php echo esc_attr($class); ?>">
		<div class="content-wrapper">

			<?php if ($primary_term) : ?>
				<h6 class="wp-block-heading has-bright-orange-color has-text-color">
					<a href="<?php echo esc_url(get_term_link($primary_term)); ?>" class="type-link">
						<?php echo esc_html(strtoupper($primary_term->name)); ?>
					</a>
				</h6>
			<?php endif; ?>

			<h1 class="wp-block-heading">
				<?php echo esc_html(get_the_title()); ?>
			</h1>

		</div>
	</div>
</section>
