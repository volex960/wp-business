<?php
/**
 * Template Name: صفحة تواصل
 * Description: صفحة تواصل بعمودين: نموذج وبيانات اتصال.
 *
 * @package vizora-business
 */

get_header();
?>
<div class="entry"><div class="wrap">
<?php
while ( have_posts() ) :
	the_post();
	?>
	<h1><?php the_title(); ?></h1>
	<div class="contact-grid">
		<div class="content">
			<?php the_content(); ?>
			<form class="cform" method="post" action="<?php echo esc_url( get_permalink() ); ?>" onsubmit="return false;">
				<div class="frow">
					<label for="cf-name"><?php esc_html_e( 'الاسم', 'vizora-business' ); ?></label>
					<input id="cf-name" name="cf-name" type="text" placeholder="<?php esc_attr_e( 'اسمك الكامل', 'vizora-business' ); ?>">
				</div>
				<div class="frow">
					<label for="cf-mail"><?php esc_html_e( 'البريد الإلكتروني', 'vizora-business' ); ?></label>
					<input id="cf-mail" name="cf-mail" type="email" placeholder="name@example.com">
				</div>
				<div class="frow">
					<label for="cf-company"><?php esc_html_e( 'الشركة', 'vizora-business' ); ?></label>
					<input id="cf-company" name="cf-company" type="text" placeholder="<?php esc_attr_e( 'اسم الشركة (اختياري)', 'vizora-business' ); ?>">
				</div>
				<div class="frow">
					<label for="cf-msg"><?php esc_html_e( 'ما تحتاجه', 'vizora-business' ); ?></label>
					<textarea id="cf-msg" name="cf-msg" rows="5" placeholder="<?php esc_attr_e( 'اكتب سطرين عن العملية التي تريد تحسينها.', 'vizora-business' ); ?>"></textarea>
				</div>
				<button class="btn" type="submit"><?php esc_html_e( 'إرسال', 'vizora-business' ); ?></button>
				<p class="form-note"><?php esc_html_e( 'هذا النموذج واجهة فقط: لا يرسل بريدًا في هذه النسخة. اربطه ببريدك أو بإضافة نماذج مثل Contact Form 7 ليبدأ الإرسال.', 'vizora-business' ); ?></p>
			</form>
		</div>
		<aside class="info-card">
			<h3><?php esc_html_e( 'بيانات الاتصال (تجريبية)', 'vizora-business' ); ?></h3>
			<ul>
				<li><span><?php esc_html_e( 'البريد', 'vizora-business' ); ?></span><a href="mailto:hello@example.com">hello@example.com</a></li>
				<li><span><?php esc_html_e( 'الهاتف', 'vizora-business' ); ?></span><a href="tel:+201000000000" dir="ltr">+20 100 000 0000</a></li>
				<li><span><?php esc_html_e( 'العنوان', 'vizora-business' ); ?></span><?php esc_html_e( 'القاهرة الجديدة، مصر', 'vizora-business' ); ?></li>
				<li><span><?php esc_html_e( 'المواعيد', 'vizora-business' ); ?></span><?php esc_html_e( 'الأحد – الخميس، ١٠ص – ٦م', 'vizora-business' ); ?></li>
			</ul>
			<p class="info-note"><?php esc_html_e( 'الأسماء والأرقام والمواعيد أعلاه بيانات خيالية داخل القالب. استبدلها ببياناتك من محرر الصفحة أو من التذييل.', 'vizora-business' ); ?></p>
		</aside>
	</div>
	<?php
endwhile;
?>
</div></div>
<?php
get_footer();
