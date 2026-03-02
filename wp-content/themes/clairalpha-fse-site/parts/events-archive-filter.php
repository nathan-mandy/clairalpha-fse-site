<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$terms = get_terms([
    'taxonomy'   => 'event_category', 
    'hide_empty' => false,
]);
?>

<div class="archive-filter">

    <div class="filter-category">
        <div class="filter-heading" data-default="Topics"> Topics </div>

        <ul class="filter-category-lists">
            <li class="wp-block-button">
                <button type="button" class="category-filter-btn is-all active wp-block-button__link wp-element-button" data-term="" data-name="Topics"> All</button>
            </li>

            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                <?php foreach ( $terms as $term ) : ?>
                    <li class="wp-block-button">
                        <button type="button" class="category-filter-btn wp-block-button__link wp-element-button" data-term="<?php echo esc_attr( $term->term_id ); ?>" data-name="<?php echo esc_attr( $term->name ); ?>">
                            <?php echo esc_html( $term->name ); ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>

        </ul>
    </div>

    <div class="filter-search">
        <form id="ajax-search-form" class="search-form">
            <input type="search" class="search-field" name="search" placeholder="Search">
            <input type="submit" class="search-submit" value="Search">
        </form>
    </div>

</div>
