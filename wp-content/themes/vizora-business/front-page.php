<?php
/**
 * Front page: hero, services, process, latest posts.
 *
 * @package vizora-business
 */
get_header();
?>
<section class="hero">
	<div class="wrap">
		<div>
			<h1><?php echo esc_html( get_theme_mod( 'vizora_hero_title', 'نبني الأنظمة التي تُشغّل عملك، لا عروضًا تُعلَّق على الحائط.' ) ); ?></h1>
			<p><?php echo esc_html( get_theme_mod( 'vizora_hero_text', 'فريق صغير يعمل مع الشركات المتوسطة على العمليات والتقارير والأتمتة. نبدأ بتشخيص مكتوب، وننتهي بنظام يعمل بدوننا.' ) ); ?></p>
			<a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'احجز جلسة تشخيص', 'vizora-business' ); ?></a>
			<a class="btn ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'الخدمات', 'vizora-business' ); ?></a>
		</div>
		<div class="hero-card">
			<h3><?php esc_html_e( 'مؤشرات نموذجية (بيانات تجريبية)', 'vizora-business' ); ?></h3>
			<ul>
				<li><span><?php esc_html_e( 'متوسط مدة المشروع', 'vizora-business' ); ?></span><b>6 أسابيع</b></li>
				<li><span><?php esc_html_e( 'عملاء في الدورة الحالية', 'vizora-business' ); ?></span><b>8</b></li>
				<li><span><?php esc_html_e( 'تقارير آلية شهريًا', 'vizora-business' ); ?></span><b>40+</b></li>
			</ul>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head">
			<h2><?php esc_html_e( 'ما نفعله', 'vizora-business' ); ?></h2>
			<p><?php esc_html_e( 'ثلاث خدمات فقط، لأن التخصص أهم من القائمة الطويلة.', 'vizora-business' ); ?></p>
		</div>
		<div class="grid">
			<article class="card"><div class="num">1</div><h3><?php esc_html_e( 'تشخيص العمليات', 'vizora-business' ); ?></h3><p><?php esc_html_e( 'نرسم مسار العمل الحالي ونحدد أين يتوقف الفريق وأين تُكرَّر المهمة نفسها.', 'vizora-business' ); ?></p></article>
			<article class="card"><div class="num">2</div><h3><?php esc_html_e( 'أتمتة التقارير', 'vizora-business' ); ?></h3><p><?php esc_html_e( 'تقرير واحد شهري يُبنى آليًا من مصادرك، بلا نسخ ولصق ولا ملفات متعددة.', 'vizora-business' ); ?></p></article>
			<article class="card"><div class="num">3</div><h3><?php esc_html_e( 'تدريب الفريق', 'vizora-business' ); ?></h3><p><?php esc_html_e( 'جلسات قصيرة على النظام الجديد، مع دليل مكتوب بالعربية يبقى بعدنا.', 'vizora-business' ); ?></p></article>
		</div>
	</div>
</section>

<section class="sec alt">
	<div class="wrap">
		<div class="sec-head">
			<h2><?php esc_html_e( 'أحدث المقالات', 'vizora-business' ); ?></h2>
			<p><?php esc_html_e( 'ما نتعلمه من مشاريعنا، مكتوبًا بلا حشو.', 'vizora-business' ); ?></p>
		</div>
		<div class="posts">
			<?php
			$vizora_latest = new WP_Query( array( 'posts_per_page' => 4, 'ignore_sticky_posts' => true ) );
			if ( $vizora_latest->have_posts() ) :
				while ( $vizora_latest->have_posts() ) :
					$vizora_latest->the_post();
					?>
					<article class="post">
						<div class="body">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<article class="post"><div class="body"><h3><?php esc_html_e( 'لا توجد مقالات بعد', 'vizora-business' ); ?></h3><p class="meta"><?php esc_html_e( 'أضف أول مقالة من لوحة التحكم.', 'vizora-business' ); ?></p></div></article>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
