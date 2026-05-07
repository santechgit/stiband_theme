<?php
/**
 * Stiband Flow theme functions and definitions.
 *
 * @package Stiband_Flow
 */

if ( ! defined( 'STIBAND_FLOW_VERSION' ) ) {
	define( 'STIBAND_FLOW_VERSION', '1.0.0' );
}

if ( ! function_exists( 'stiband_flow_setup' ) ) :
	function stiband_flow_setup() {
		load_theme_textdomain( 'stiband-flow', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'post-formats', array( 'aside', 'gallery', 'link', 'image', 'quote', 'video', 'audio' ) );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'custom-background', array(
			'default-color' => '0d0d0f',
		) );
		add_theme_support( 'customize-selective-refresh-widgets' );

		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'stiband-flow' ),
			'social'  => esc_html__( 'Social Links Menu', 'stiband-flow' ),
			'footer'  => esc_html__( 'Footer Menu', 'stiband-flow' ),
		) );

		add_image_size( 'stiband-flow-hero', 1920, 1080, true );
		add_image_size( 'stiband-flow-album', 700, 700, true );
		add_image_size( 'stiband-flow-card', 600, 400, true );
	}
endif;
add_action( 'after_setup_theme', 'stiband_flow_setup' );

/**
 * Set the content width.
 */
function stiband_flow_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'stiband_flow_content_width', 1240 );
}
add_action( 'after_setup_theme', 'stiband_flow_content_width', 0 );

/**
 * Register widget areas.
 */
function stiband_flow_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'stiband-flow' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Widgets in the sidebar.', 'stiband-flow' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar( array(
			'name'          => sprintf( esc_html__( 'Footer %d', 'stiband-flow' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => esc_html__( 'Footer widget area.', 'stiband-flow' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'stiband_flow_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function stiband_flow_scripts() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style( 'stiband-flow-fonts', 'https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap', array(), null );
	wp_enqueue_style( 'stiband-flow-style', get_stylesheet_uri(), array(), STIBAND_FLOW_VERSION );
	wp_enqueue_style( 'stiband-flow-main', $theme_uri . '/assets/css/theme.css', array( 'stiband-flow-style' ), STIBAND_FLOW_VERSION );

	wp_enqueue_script( 'stiband-flow-script', $theme_uri . '/assets/js/theme.js', array(), STIBAND_FLOW_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'stiband_flow_scripts' );

/**
 * Custom Post Types & Customizer.
 */
require get_template_directory() . '/inc/cpt.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/siteorigin-panels.php';
require get_template_directory() . '/inc/demo-importer.php';

/**
 * Body classes.
 */
function stiband_flow_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	if ( is_front_page() ) {
		$classes[] = 'has-overlay-header';
	}
	return $classes;
}
add_filter( 'body_class', 'stiband_flow_body_classes' );

/**
 * Pingback header.
 */
function stiband_flow_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'stiband_flow_pingback_header' );

/**
 * Excerpt customisation.
 */
function stiband_flow_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'stiband_flow_excerpt_more' );

function stiband_flow_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'stiband_flow_excerpt_length', 999 );
