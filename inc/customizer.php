<?php
/**
 * Customizer settings
 *
 * @package WooSingle
 */

if (!defined("ABSPATH")) {
    exit();
}

/**
 * Add customizer settings
 */
function woosingle_customize_register($wp_customize)
{
    $wp_customize->add_section("woosingle_hero", [
        "title" => esc_html__("Hero Section", "woosingle"),
        "priority" => 30,
    ]);

    $wp_customize->add_setting("woosingle_hero_title", [
        "default" => esc_html__("Welcome to Our Store", "woosingle"),
        "sanitize_callback" => "sanitize_text_field",
        "transport" => "refresh",
    ]);

    $wp_customize->add_control("woosingle_hero_title", [
        "label" => esc_html__("Hero Title", "woosingle"),
        "section" => "woosingle_hero",
        "type" => "text",
    ]);

    $wp_customize->add_setting("woosingle_hero_subtitle", [
        "default" => esc_html__("Discover our amazing products", "woosingle"),
        "sanitize_callback" => "sanitize_text_field",
        "transport" => "refresh",
    ]);

    $wp_customize->add_control("woosingle_hero_subtitle", [
        "label" => esc_html__("Hero Subtitle", "woosingle"),
        "section" => "woosingle_hero",
        "type" => "text",
    ]);

    $wp_customize->add_setting("woosingle_hero_cta_text", [
        "default" => esc_html__("Shop Now", "woosingle"),
        "sanitize_callback" => "sanitize_text_field",
        "transport" => "refresh",
    ]);

    $wp_customize->add_control("woosingle_hero_cta_text", [
        "label" => esc_html__("CTA Button Text", "woosingle"),
        "section" => "woosingle_hero",
        "type" => "text",
    ]);

    $wp_customize->add_setting("woosingle_hero_cta_link", [
        "default" => "#products",
        "sanitize_callback" => "esc_url_raw",
        "transport" => "refresh",
    ]);

    $wp_customize->add_control("woosingle_hero_cta_link", [
        "label" => esc_html__("CTA Button Link", "woosingle"),
        "section" => "woosingle_hero",
        "type" => "text",
    ]);

    $wp_customize->add_section("woosingle_colors", [
        "title" => esc_html__("Theme Colors", "woosingle"),
        "priority" => 40,
    ]);

    $wp_customize->add_setting("woosingle_primary_color", [
        "default" => "#0073aa",
        "sanitize_callback" => "sanitize_hex_color",
        "transport" => "refresh",
    ]);

    $wp_customize->add_control(
        new WP_Customize_Color_Control($wp_customize, "woosingle_primary_color", [
            "label" => esc_html__("Primary Color", "woosingle"),
            "section" => "woosingle_colors",
        ]),
    );
}
add_action("customize_register", "woosingle_customize_register");

/**
 * Output customizer CSS
 */
function woosingle_customizer_css()
{
    $primary_color = get_theme_mod("woosingle_primary_color", "#0073aa"); ?>
    <?php
}
add_action("wp_head", "woosingle_customizer_css");
