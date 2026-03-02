<?php
/*
* Career Banner Section
*/
$career_hero_banner = get_field('career_hero_banner');
$background_style = $career_hero_banner
	? "background-image:url('{$career_hero_banner}'); background-size:cover;"
	: "background-color:#f5f5f5;"; // Default background color if video is not available
?>
<div class="wp-block-group alignfull hero-banner-section is-layout-constrained wp-block-group-is-layout-constrained has-background" style="min-height:650px; <?php echo $background_style; ?>">
	<div class="wp-block-columns alignwide are-vertically-aligned-center is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
		<div class="wp-block-column is-vertically-aligned-center is-layout-flow wp-block-column-is-layout-flow" style="flex-basis:600px">
			<h1 class="wp-block-heading has-text-color has-link-color" style="color:#ffffff"><?php echo get_the_title(); ?></h1>
			<p class="has-text-color has-link-color" style="color:#ffffff;margin-top:var(--wp--preset--spacing--30);margin-right:0;margin-bottom:var(--wp--preset--spacing--30);margin-left:0"><?php echo get_the_excerpt(); ?></p>
			<div class="wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex">
				<div class="wp-block-button">
					<a class="wp-block-button__link wp-element-button">Request A Free Consultation</a>
				</div>
			</div>
		</div>
	</div>
</div>
