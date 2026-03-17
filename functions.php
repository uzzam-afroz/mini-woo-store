<?php
/**
 * WooSingle Theme Functions
 *
 * @package WooSingle
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$woosingle_version = '1.0.0';

if ( ! isset( $content_width ) ) {
    $content_width = 1200;
}

/**
 * Theme setup
 */
function woosingle_setup() {
    load_theme_textdomain( 'woosingle', get_template_directory() . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_theme_support( 'custom-header', array(
        'default-image' => '',
        'flex-height'   => true,
        'flex-width'    => true,
        'uploads'       => true,
    ) );

    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    add_theme_support( 'customize-selective-refresh-widgets' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'woosingle' ),
        'footer'  => esc_html__( 'Footer Menu', 'woosingle' ),
    ) );
}
add_action( 'after_setup_theme', 'woosingle_setup' );

/**
 * Register widget areas
 */
function woosingle_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'woosingle' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'woosingle' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'woosingle_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function woosingle_scripts() {
    global $woosingle_version;

    wp_enqueue_style( 'woosingle-style', get_stylesheet_uri(), array(), $woosingle_version );

    wp_enqueue_script( 'woosingle-main', get_template_directory_uri() . '/js/main.js', array(), $woosingle_version, true );

    wp_localize_script( 'woosingle-main', 'woosingleData', array(
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'woosingle_nonce' ),
        'homeUrl'   => home_url( '/' ),
    ) );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'woosingle_scripts' );

/**
 * WooCommerce Support
 */
function woosingle_woocommerce_support() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'woosingle_woocommerce_support' );

/**
 * Remove default WooCommerce styles
 */
function woosingle_dequeue_woocommerce_styles( $enqueue_styles ) {
    unset( $enqueue_styles['woocommerce-general'] );
    unset( $enqueue_styles['woocommerce-layout'] );
    unset( $enqueue_styles['woocommerce-smallscreen'] );
    return $enqueue_styles;
}
add_filter( 'woocommerce_enqueue_styles', 'woosingle_dequeue_woocommerce_styles' );

/**
 * Include files
 */
function woosingle_include_files() {
    require get_template_directory() . '/inc/customizer.php';
    require get_template_directory() . '/inc/woocommerce.php';
    require get_template_directory() . '/inc/ajax.php';
    require get_template_directory() . '/inc/class-case-study-cpt.php';

    new WooSingle_Case_Study_CPT();
}
add_action( 'after_setup_theme', 'woosingle_include_files' );

/**
 * Add body classes
 */
function woosingle_body_classes( $classes ) {
    if ( is_multi_author() ) {
        $classes[] = 'group-blog';
    }

    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    if ( ! empty( get_theme_mod( 'woosingle_header_layout', 'default' ) ) ) {
        $classes[] = 'header-' . get_theme_mod( 'woosingle_header_layout', 'default' );
    }

    return $classes;
}
add_filter( 'body_class', 'woosingle_body_classes' );

/**
 * Get WooCommerce cart count
 */
function woosingle_get_cart_count() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return 0;
    }
    return WC()->cart->get_cart_contents_count();
}

/**
 * AJAX cart count update
 */
function woosingle_ajax_get_cart_count() {
    check_ajax_referer( 'woosingle_nonce', 'security' );

    $count = woosingle_get_cart_count();

    wp_send_json_success( array(
        'count' => $count,
    ) );

    wp_die();
}
add_action( 'wp_ajax_woosingle_get_cart_count', 'woosingle_ajax_get_cart_count' );
add_action( 'wp_ajax_nopriv_woosingle_get_cart_count', 'woosingle_ajax_get_cart_count' );

/**
 * Output modals on all pages
 */
function woosingle_output_modals() {
    get_template_part( 'template-parts/modals' );
}
add_action( 'wp_footer', 'woosingle_output_modals' );
