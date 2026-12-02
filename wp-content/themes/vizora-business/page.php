<?php
/**
 * Page template.
 *
 * @package vizora-business
 */
get_header();
?>
<div class="entry"><div class="wrap">
<?php while ( have_posts() ) : the_post(); ?>
	<h1><?php the_title(); ?></h1>
	<div class="content"><?php the_content(); ?></div>
<?php endwhile; ?>
</div></div>
<?php
get_footer();
