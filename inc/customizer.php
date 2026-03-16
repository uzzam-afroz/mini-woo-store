<?php
/**
 * Customizer settings
 *
 * @package WooSingle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add customizer settings
 */
function woosingle_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'woosingle_hero', array(
        'title'    => esc_html__( 'Hero Section', 'woosingle' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'woosingle_hero_title', array(
        'default'           => esc_html__( 'Welcome to Our Store', 'woosingle' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'woosingle_hero_title', array(
        'label'   => esc_html__( 'Hero Title', 'woosingle' ),
        'section' => 'woosingle_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'woosingle_hero_subtitle', array(
        'default'           => esc_html__( 'Discover our amazing products', 'woosingle' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'woosingle_hero_subtitle', array(
        'label'   => esc_html__( 'Hero Subtitle', 'woosingle' ),
        'section' => 'woosingle_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'woosingle_hero_cta_text', array(
        'default'           => esc_html__( 'Shop Now', 'woosingle' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'woosingle_hero_cta_text', array(
        'label'   => esc_html__( 'CTA Button Text', 'woosingle' ),
        'section' => 'woosingle_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'woosingle_hero_cta_link', array(
        'default'           => '#products',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'woosingle_hero_cta_link', array(
        'label'   => esc_html__( 'CTA Button Link', 'woosingle' ),
        'section' => 'woosingle_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_section( 'woosingle_colors', array(
        'title'    => esc_html__( 'Theme Colors', 'woosingle' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'woosingle_primary_color', array(
        'default'           => '#0073aa',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'woosingle_primary_color', array(
        'label'   => esc_html__( 'Primary Color', 'woosingle' ),
        'section' => 'woosingle_colors',
    ) ) );
}
add_action( 'customize_register', 'woosingle_customize_register' );

/**
 * Output customizer CSS
 */
function woosingle_customizer_css() {
    $primary_color = get_theme_mod( 'woosingle_primary_color', '#0073aa' );
    ?>
    <style type="text/css">
        :root {
            --woosingle-primary: <?php echo esc_html( $primary_color ); ?>;
        }
        .hero__cta,
        .product-card__btn,
        .cart-modal__btn--checkout,
        .checkout-modal__submit,
        .header__cart-count {
            background-color: <?php echo esc_html( $primary_color ); ?>;
        }
        .hero__cta:hover,
        .product-card__btn:hover,
        .cart-modal__btn--checkout:hover {
            background-color: <?php echo esc_html( $primary_color ); ?>;
            filter: brightness(0.9);
        }
    </style>
    <?php
}
add_action( 'wp_head', 'woosingle_customizer_css' );
