<?php
/**
 * Related Projects based on condtions If not selected any project it displayed on the query based
 */
$project_heading = esc_attr(get_option('related_project_heading'));
$project_content = esc_attr(get_option('related_project_content'));
?>
<div class="wp-block-group alignwide is-content-justification-center related-project-wrapper" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--80);padding:0px;">
	<div class="related-project-container">
	<?php if ($project_heading) : ?>
		<h2 class="wp-block-heading has-text-align-center is-style-heading-with-border"><?php echo $project_heading; ?></h2>
	<?php endif; ?>
	<?php if ($project_content) : ?>
		<p class="has-text-align-center related-desc"><?php echo $project_content; ?></p>
	<?php endif; ?>
	<?php
	$related_projects = get_field('related_projects');
	if( $related_projects ): ?>
		<div class="related-project-grid">
			<?php foreach( $related_projects as $post ):
				setup_postdata($post);
					Portfolio_Template::project_card($post->ID);
				endforeach;
			?>
		</div>
		<?php
		wp_reset_postdata();
	else :
			$current_post_id = get_the_ID();
			$args = array(
				'post_type'      => 'portfolio',
				'posts_per_page' => 3,
				'post__not_in'   => array($current_post_id),
				'orderby'        => 'rand',
			);
			$related_projects_query = new WP_Query($args);
			if ($related_projects_query->have_posts()) :
				?>
				<div class="related-project-grid">
					<?php
					while ($related_projects_query->have_posts()) : $related_projects_query->the_post();
						Portfolio_Template::project_card($post->ID);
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
