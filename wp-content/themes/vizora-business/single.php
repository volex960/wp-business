<?php
/**
 * Single post.
 *
 * @package vizora-business
 */
get_header();
?>
<div class="entry"><div class="wrap">
<?php while ( have_posts() ) : the_post(); ?>
	<h1><?php the_title(); ?></h1>
	<p class="meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
	<div class="content"><?php the_content(); ?></div>
<?php endwhile; ?>
</div></div>
<?php
get_footer();
