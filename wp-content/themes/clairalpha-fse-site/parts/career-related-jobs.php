<?php
/**
 * Related Jobs based on condtions If not selected any job it displayed on the query based
 */
$job_heading = esc_attr(get_option('related_job_heading'));
$job_content = esc_attr(get_option('related_job_content'));
?>
<div class="wp-block-group alignwide is-content-justification-center related-job-wrapper" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--80);padding:0px;">
	<div class="related-job-container">
	<?php if ($job_heading) : ?>
		<h2 class="wp-block-heading has-text-align-center is-style-heading-with-border"><?php echo $job_heading; ?></h2>
	<?php endif; ?>
	<?php if ($job_content) : ?>
		<p class="has-text-align-center related-desc"><?php echo $job_content; ?></p>
	<?php endif; ?>
	<?php
	$related_jobs = get_field('related_jobs');
	if( $related_jobs ): ?>
		<div class="related-job-grid">
			<?php foreach( $related_jobs as $post ):
				setup_postdata($post);
					Career_Template::job_card($post->ID);
				endforeach;
			?>
		</div>
		<?php
		wp_reset_postdata();
	else :
			$current_post_id = get_the_ID();
			$args = array(
				'post_type'      => 'career',
				'posts_per_page' => 4,
				'post__not_in'   => array($current_post_id),
				'orderby'        => 'rand',
			);
			$related_job_query = new WP_Query($args);
			if ($related_job_query->have_posts()) :
				?>
				<div class="related-job-grid">
					<?php
					while ($related_job_query->have_posts()) : $related_job_query->the_post();
						Career_Template::job_card($post->ID);
					endwhile;
					?>
				</div>
				<?php
			endif;
			wp_reset_postdata();
	endif;
	?>
	</div>
</div>
