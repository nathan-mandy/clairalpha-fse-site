<?php
// Fetch recent posts
$args = array(
	'post_type'      => 'events',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
);

$recent_posts = new WP_Query($args);
?>

<?php if ($recent_posts->have_posts()) : ?>
<div class="event-recent-post-widget">
	<h5 class="wp-block-heading eyebrow-underline">Recent Posts</h5>
	<div class="sidebar-posts-wrapper">
		<?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
			<a href="<?php the_permalink(); ?>" class="sidebar-post">
				<div class="sidebar-post-thumbnail">
					<?php if (has_post_thumbnail()) : ?>
						<?php the_post_thumbnail('thumbnail', ['alt' => esc_attr(get_the_title())]); ?>
					<?php else : ?>
						<img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/no-thumbnail.png'); ?>" alt="No Image Available">
					<?php endif; ?>
				</div>
				<div class="sidebar-post-content">
					<h6 class="sidebar-post-title"><?php the_title(); ?></h6>
					<div class="sidebar-post-meta">
						<span class="calendar-icon">
							<img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/post-calander.svg'); ?>" alt="calander-icon" /></span>
						<span class="event-date"><?php echo get_the_date( 'M j, Y', get_the_ID() ); ?></span>
					</div>
				</div>
			</a>
		<?php endwhile; ?>
	</div>
</div>
<?php else : ?>
	<p>No Recent Posts Found.</p>
<?php endif; ?>

<?php wp_reset_postdata(); ?>
