<?php
global $post;
$class = !has_post_thumbnail() ? ' has-no-thumbnail' : '';
$term = get_the_terms($post, 'category');
?>
<section class="wp-block-group alignfull detail-banner">
	<div class="blog-detail-hero wp-block-group alignfull<?php echo $class; ?>">
		<div class="content-wrapper">
			<h6 class="wp-block-heading has-bright-orange-color has-text-color">
				<a href="/blog/category/<?php echo $term[0]->slug; ?>" class="type-link"><?php echo strtoupper($term[0]->name); ?></a>
			</h6>
			<h1 class="wp-block-heading"><?php the_title(); ?></h1>
		</div>
	</div>
</section>
