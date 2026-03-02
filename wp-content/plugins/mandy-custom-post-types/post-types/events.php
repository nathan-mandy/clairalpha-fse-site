<?php
namespace Mandy\Posttypes;

class Events extends \Mandy\Custom_Post_Type {
	static $name = 'events';

	static $placeholder_text = 'Enter Events Name';

	static $labels = [
		'menu_name'     => 'Events',
		'singular'      => 'Events',
		'plural'        => 'Events',
		'all_items'     => 'All Events',
	];

	static $options = [
		'has_archive'        => true,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-calendar',
		'rewrite'            => ['slug' => 'event', 'with_front' => false],
		'supports'           => ['title', 'editor', 'custom-fields', 'thumbnail', 'excerpt'],
	];

	static $field_group = [
		'key'                   => 'group_events_cpt',
		'title'                 => 'Events',
		'menu_order'            => 0,
		'position'              => 'acf_after_title',
		'style'                 => 'seamless',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'fields'                => [
			[
				'key'     => 'field_events_location',
				'label'   => 'Event Location',
				'name'    => 'event_location',
				'type'    => 'text',
				'wrapper' => ['width' => '50%'],
			],
			[
				'key'     => 'field_events_date',
				'label'   => 'Event Date',
				'name'    => 'event_date',
				'type'    => 'date_picker',
				'wrapper' => ['width' => '50%'],
			],
		],
		'location'              => [
			[
				[
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'events',
				],
			],
		],
	];

    /**
     * Register Event Categories taxonomy
    */
    public static function register_taxonomy() {

        $labels = [
            'name'              => 'Event Categories',
            'singular_name'     => 'Event Category',
            'search_items'      => 'Search Event Categories',
            'all_items'         => 'All Event Categories',
            'parent_item'       => 'Parent Event Category',
            'parent_item_colon' => 'Parent Event Category:',
            'edit_item'         => 'Edit Event Category',
            'update_item'       => 'Update Event Category',
            'add_new_item'      => 'Add New Event Category',
            'new_item_name'     => 'New Event Category Name',
            'menu_name'         => 'Event Categories',
        ];

        register_taxonomy('event_category', ['events'], [
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => [
                'slug' => 'event-category',
                'with_front' => false,
            ],
            'show_in_rest'      => true,
        ]);
    }


	/**
	 * Add custom body class for event pages
	 */
	public static function body_class($classes) {
		if (in_array('single-event', $classes)) {
			$classes[] = 'event-landing-page';
		}
		return $classes;
	}

	/**
	 * Initialize the post type and fields
	 */
	public static function initialize() {
		parent::initialize();

		if (function_exists('acf_add_local_field_group')) {
			acf_add_local_field_group(static::$field_group);
		}

        self::register_taxonomy();
        
		add_filter('body_class', [__CLASS__, 'body_class']);
	}
}

add_action('after_setup_theme', ['\\Mandy\\Posttypes\\Events', 'initialize']);
