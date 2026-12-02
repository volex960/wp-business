<?php
/**
 * Site footer.
 *
 * @package vizora-business
 */
?>
</main>
<footer class="site-foot">
	<div class="wrap">
		<div class="cols">
			<div>
				<h4><?php bloginfo( 'name' ); ?></h4>
				<p style="margin:0;font-size:14.5px"><?php bloginfo( 'description' ); ?></p>
			</div>
			<div>
				<h4><?php esc_html_e( 'روابط', 'vizora-business' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
			<div>
				<h4><?php esc_html_e( 'تواصل', 'vizora-business' ); ?></h4>
				<ul>
					<li><a href="mailto:hello@example.com">hello@example.com</a></li>
					<li><a href="tel:+201000000000">+20 100 000 0000</a></li>
				</ul>
			</div>
		</div>
		<div class="copy">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php esc_html_e( 'قالب من VIZORA · ترخيص تجاري', 'vizora-business' ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
