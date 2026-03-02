<?php
global $post;
get_header();

$qo = get_queried_object();

do_action('before_archive_loop', $qo);

$archive_post_classes = ['archive-posts'];
if (is_a($qo, 'WP_Post_Type')) {
	$archive_post_classes[] = sprintf('post-type-%s', $qo->name);
}
$archive_post_classes = apply_filters('archive_loop_classes', $archive_post_classes, $qo);
?>
<section class="<?php echo implode(' ', $archive_post_classes); ?>">
	<?php 
	if (have_posts()) :
		$post_index = 1;
		while (have_posts()) {
			the_post();
			do_action('before_archive_post', $post, $post_index);
			do_action('the_archive_post', $post);
			do_action('after_archive_post', $post, $post_index);
			$post_index++;
		}
	?>
	<?php else : ?>
		<div class="no-results">
			<h2><?php _e('Nothing Found'); ?></h2>
			<p><?php _e('Sorry, but nothing matched your search terms. Please try again with some different keywords.'); ?></p>
		</div>
	<?php endif; ?>
</section>
<?php
do_action('after_archive_loop', $qo);

get_footer();
