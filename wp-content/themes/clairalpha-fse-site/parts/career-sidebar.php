<?php
/*
* Career Sidebar
* Sticky Content Update
*/
$career_designation = get_field('job_designation_field');
$career_location    = get_field('job_location_field');
$career_description = get_field('job_short_description_field');
?>
<div class="career-sidebar">
	<div class="career-sidebar-content">
		<?php if ($career_designation): ?>
			<h4 class="wp-block-heading is-style-heading-with-border"><?php echo esc_html($career_designation); ?></h4>
		<?php endif; ?>
		<?php if ($career_location): ?>
		<div class="career-location">
			<span class="location-icon">
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/location-icon.svg" alt="<?php echo $career_location; ?>" />
			</span>
			<?php echo $career_location; ?>
		</div>
		<?php endif; ?>
		<?php if ($career_description): ?>
			<p><?php echo esc_html($career_description); ?></p>
		<?php endif; ?>
	</div>
</div>
