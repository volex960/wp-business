<?php
/**
 * Fallback template: post list.
 *
 * @package vizora-business
 */
get_header();
?>
<div class="entry"><div class="wrap">
	<h1><?php echo esc_html( get_the_archive_title() ? wp_strip_all_tags( get_the_archive_title() ) : get_bloginfo( 'name' ) ); ?></h1>
	<div class="posts">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article class="post"><div class="body">
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
		</div></article>
	<?php endwhile; else : ?>
		<p><?php esc_html_e( 'لا يوجد محتوى بعد.', 'vizora-business' ); ?></p>
	<?php endif; ?>
	</div>
	<?php the_posts_pagination(); ?>
</div></div>
<?php
get_footer();
