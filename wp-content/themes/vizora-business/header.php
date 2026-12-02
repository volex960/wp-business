<?php
/**
 * Site header.
 *
 * @package vizora-business
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'تخطَّ إلى المحتوى', 'vizora-business' ); ?></a>
<header class="site-head">
	<div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php bloginfo( 'name' ); ?>
			<span><?php bloginfo( 'description' ); ?></span>
		</a>
		<nav class="nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'vizora-business' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
		<a class="head-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'اطلب استشارة', 'vizora-business' ); ?></a>
	</div>
</header>
<?php vizora_business_demo_notice(); ?>
<main id="main">
