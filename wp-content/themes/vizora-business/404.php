<?php
/**
 * 404 template.
 *
 * @package vizora-business
 */
get_header();
?>
<div class="entry"><div class="wrap">
	<h1><?php esc_html_e( 'الصفحة غير موجودة', 'vizora-business' ); ?></h1>
	<p><?php esc_html_e( 'الرابط الذي فتحته لم يعد موجودًا. جرّب العودة إلى الصفحة الرئيسية أو فتح صفحة الخدمات.', 'vizora-business' ); ?></p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'vizora-business' ); ?></a>
	<a class="btn ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'الخدمات', 'vizora-business' ); ?></a></p>
</div></div>
<?php
get_footer();
