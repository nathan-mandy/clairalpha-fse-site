<?php
/*
* Blog Hero Banner Section
*/
?>
<section class="wp-block-group alignfull">
	<div class="wp-block-group alignfull is-layout-constrained wp-block-group-is-layout-constrained" style="background-color:var(--wp--preset--color--whitish-gray);padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
		<div class="wp-block-columns alignwide are-vertically-aligned-center is-content-justification-center is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
			<div class="wp-block-column is-vertically-aligned-center is-layout-flow wp-block-column-is-layout-flow">
				<?php if (!is_search()) : ?>
					<h2 class="wp-block-heading has-text-align-center"><?php the_archive_title(); ?></h2>
				<?php else : ?>
					<h2 class="wp-block-heading has-text-align-center"><?php printf( esc_html__( 'Search Results for: %s', 'your-text-domain' ), '<span>' . get_search_query() . '</span>' ); ?></h2>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
