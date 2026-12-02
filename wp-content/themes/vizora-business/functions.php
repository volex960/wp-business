<?php
/**
 * VIZORA Business theme bootstrap.
 *
 * @package vizora-business
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VIZORA_BUSINESS_VERSION', '1.0.0' );

function vizora_business_setup() {
	load_theme_textdomain( 'vizora-business', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 48, 'width' => 200, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية', 'vizora-business' ),
			'footer'  => __( 'روابط التذييل', 'vizora-business' ),
		)
	);
}
add_action( 'after_setup_theme', 'vizora_business_setup' );

function vizora_business_assets() {
	wp_enqueue_style( 'vizora-business', get_stylesheet_uri(), array(), VIZORA_BUSINESS_VERSION );
}
add_action( 'wp_enqueue_scripts', 'vizora_business_assets' );

function vizora_business_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'الشريط الجانبي', 'vizora-business' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'يظهر أسفل المقالات.', 'vizora-business' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'vizora_business_widgets' );

/**
 * Demo banner: shown only when the demo flag is on, so buyers never ship it by accident.
 */
function vizora_business_demo_notice() {
	if ( ! get_theme_mod( 'vizora_demo_mode', true ) ) {
		return;
	}
	echo '<div class="wrap"><p class="demo-note" style="margin:10px 0 0;padding:10px 14px;background:#fff4ef;border:1px solid #f0c9b8;border-radius:10px;font-size:12.5px;color:#8c3f22">';
	echo esc_html__( 'بيانات تجريبية: أسماء العملاء والأرقام والأسعار في هذا العرض أمثلة خيالية داخل القالب.', 'vizora-business' );
	echo '</p></div>';
}

/**
 * Customizer: hero copy and the demo-data notice toggle.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function vizora_business_customize( $wp_customize ) {
	$wp_customize->add_section(
		'vizora_business_home',
		array(
			'title'    => __( 'إعدادات VIZORA Business', 'vizora-business' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'vizora_hero_title',
		array(
			'default'           => 'نبني الأنظمة التي تُشغّل عملك، لا عروضًا تُعلَّق على الحائط.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'vizora_hero_title',
		array(
			'label'   => __( 'عنوان الواجهة', 'vizora-business' ),
			'section' => 'vizora_business_home',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'vizora_hero_text',
		array(
			'default'           => 'فريق صغير يعمل مع الشركات المتوسطة على العمليات والتقارير والأتمتة. نبدأ بتشخيص مكتوب، وننتهي بنظام يعمل بدوننا.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'vizora_hero_text',
		array(
			'label'   => __( 'نص الواجهة', 'vizora-business' ),
			'section' => 'vizora_business_home',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'vizora_demo_mode',
		array(
			'default'           => true,
			'sanitize_callback' => 'vizora_business_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'vizora_demo_mode',
		array(
			'label'       => __( 'إظهار شريط البيانات التجريبية', 'vizora-business' ),
			'description' => __( 'أطفئه بعد أن تستبدل بيانات العرض ببياناتك.', 'vizora-business' ),
			'section'     => 'vizora_business_home',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'vizora_business_customize' );

/**
 * Sanitize a checkbox setting.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function vizora_business_sanitize_checkbox( $value ) {
	return (bool) $value;
}
