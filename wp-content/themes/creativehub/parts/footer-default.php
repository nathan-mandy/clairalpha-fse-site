<?php

use Mandy\MandyMustache;

global $post;
$selected_post_id = get_option('custom_footer_options');
if ($selected_post_id) {
	$post = get_post($selected_post_id);
	if ($post && $post->post_type === 'wp_block') {
		$args['footer_default'] = apply_filters('the_content', $post->post_content);
	}
}

// Render mustache template
if (class_exists('Mandy\MandyMustache')) {
	MandyMustache::render('template/footer-default', $args);
}
