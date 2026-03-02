<?php
global $post;
$current_category = get_queried_object();

$args = array(
	'taxonomy' => 'portfolio_category',
	'orderby'  => 'term_order',
	'order'    => 'ASC'
);
$categories = get_categories($args);
?>
<div class="wp-block-group alignwide portfolio-archive-section">
	<div class="portfolio-archive-filter">
		<?php if (!empty($categories)) : ?>
			<ul class="portfolio-category">
				<li>
					<a href="<?php echo esc_url(site_url('project')); ?>" class="category-name <?php echo (is_post_type_archive('portfolio') || is_tax('portfolio_category') && empty($current_category->term_id)) ? 'active' : ''; ?>">
						All
					</a>
				</li>
				<?php foreach ($categories as $category) : ?>
					<li>
						<a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="category-name <?php echo (!empty($current_category->term_id) && $current_category->term_id === $category->term_id) ? 'active' : ''; ?>">
							<?php echo esc_html($category->name); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
