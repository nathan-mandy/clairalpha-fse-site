<?php
// Get all categories
$all_categories = get_terms([
	'taxonomy'   => 'event_category',
	'hide_empty' => true,
]);

if ( ! empty( $all_categories ) ) {
	?>
	<div class="event-categories-widget">
	<h5 class="wp-block-heading eyebrow-underline">Categories</h5>
	<ul class="event-categories-list">
	<?php
	foreach ( $all_categories as $category ) {
		echo '<li><a href="' . esc_url( get_term_link( $category ) ) . '">' . esc_html( $category->name ) . '</a></li>';
	}
	?>
	</ul>
	</div>
	<?php
} else {
	echo '<p>No categories found.</p>';
}
?>
