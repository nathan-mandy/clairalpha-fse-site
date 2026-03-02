<?php

use \Mandy\Skeletor_Block;
use Mandy\SkeletorFeaturedImageFocalPoint;

if (!class_exists('\Mandy\Skeletor_Block')) {
	return;
}

class Post_Card extends Skeletor_Block
{
	public static $title = 'Post Card';
	public static $name = 'post_card';

	/**
	 * get the categories
	 * associated with the post
	 *
	 * @param int $id
	 * @return Array
	 */
	protected static function _get_categories($id)
	{
		$taxonomy = apply_filters('category', 'category', $id);

		$terms = \get_the_terms($id, $taxonomy);
		if ($terms && !\is_wp_error($terms)) {
			return $terms;
		}

		return [];
	}

	public static function before_render($block_data)
	{
		if (!isset($block_data['post'])) {
			$block_data['post'] = null;
		}

		$post = $block_data['post'];
		$featured_image = get_post_thumbnail_id($post);
		$block_data['image'] = $featured_image
			? SkeletorFeaturedImageFocalPoint::featured_image_block($post, 'medium')
			: '<figure class="size-medium"><img class="size-medium no-thumbnail" src="' . esc_url(get_stylesheet_directory_uri() . '/images/no-thumbnail.png') . '" alt="' . esc_attr(get_the_title($post)) . '" /></figure>';

		$block_data['categories'] = [];
		if ($categories = self::_get_categories($post->ID)) {
			$are_terms_clickable = true; // Define this variable as needed
			$block_data['categories'] = array_map(function ($category) use ($are_terms_clickable) {
				return [
					'name'      => $category->name,
					'permalink' => $are_terms_clickable ? get_category_link($category) : '',
				];
			}, $categories);
		}

		$block_data['title']     = get_the_title($post);
		$block_data['content']   = get_the_excerpt($post);
		$block_data['author']    = get_the_author_meta('display_name', $post->post_author);
		$block_data['href']      = get_the_permalink($post);
		$block_data['cta']       = __('Continue Reading');

		return $block_data;
	}

	public static function block_attributes($block_attributes, $block_data)
	{
		if (isset($block_data['post'])) {
			$block_attributes['href'] = get_the_permalink($block_data['post']);
		}

		return $block_attributes;
	}
}

add_action('after_setup_theme', ['Post_Card', 'init']);
