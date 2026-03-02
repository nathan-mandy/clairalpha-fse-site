<?php

use \Mandy\Skeletor_Block;
use Mandy\SkeletorFeaturedImageFocalPoint;

if (!class_exists('\Mandy\Skeletor_Block')) {
	return;
}

class Event_Card extends Skeletor_Block
{
	public static $title = 'Event Card';
	public static $name = 'event_card';

	protected static function _get_categories($id)
	{
		$taxonomy = 'event_category';

		$terms = get_the_terms($id, $taxonomy);

		if ($terms && !is_wp_error($terms)) {
			return $terms;
		}

		return [];
	}

	public static function before_render($block_data)
	{
		if (!isset($block_data['events'])) {
			$block_data['events'] = null;
		}

		$post = $block_data['events'];

		if (!$post) {
			return $block_data;
		}

		$featured_image = get_post_thumbnail_id($post);

		$block_data['image'] = $featured_image
			? SkeletorFeaturedImageFocalPoint::featured_image_block($post, 'medium')
			: '<figure class="size-medium"><img class="size-medium no-thumbnail" src="' . esc_url(get_stylesheet_directory_uri() . '/images/no-thumbnail.png') . '" alt="' . esc_attr(get_the_title($post)) . '" /></figure>';
        
		$block_data['event_category'] = [];

		if ($categories = self::_get_categories($post->ID)) {
			$block_data['event_category'] = array_map(function ($category) {
				return [
					'name'      => $category->name,
					'permalink' => get_term_link($category),
				];
			}, $categories);
		}

		$block_data['title']   = get_the_title($post);
		$block_data['content'] = get_the_excerpt($post);
        // $block_data['event_date'] = get_field('event_date', $post->ID);
		// $block_data['event_location'] = get_field('event_location', $post->ID);
		$block_data['href']    = get_the_permalink($post);
		$block_data['cta']     = __('Continue Reading');

		return $block_data;
	}

	public static function block_attributes($block_attributes, $block_data)
	{
		if (isset($block_data['events'])) {
			$block_attributes['href'] = get_the_permalink($block_data['events']);
		}

		return $block_attributes;
	}
}


add_action('after_setup_theme', ['Event_Card', 'init']);
