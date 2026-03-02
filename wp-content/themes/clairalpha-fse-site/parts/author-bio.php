<?php
namespace Mandy\Skeletor\Blog;
use \WP_Query;
use \Post_Card;
global $post;
?>

<div class="author-bio-container">
	<h4 class="author-title">Author</h4>
	<div class="author-bio">
		<div class="author-image">
			<?php echo get_avatar($post->post_author, 63); ?>
		</div>
		<div class="author-info">
			<h6 class="name"><?php echo get_the_author_meta('display_name'); ?></h6>
			<p class="title"><?php echo get_the_author_meta('title'); ?></p>
		</div>
	</div>
	<div class="post-published-date">
		<span class="date-visible"><?php echo get_the_date( 'F j, Y' ); ?></span>
		<span class="read-visible">
			<?php
				$readingtime = Template::get_reading_time();
				$timer = $readingtime === 1 ? ' min Read' : ' mins Read';
				echo $readingtime . $timer;
			?>
		</span>
	</div>
</div>
