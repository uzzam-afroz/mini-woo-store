<?php
/**
 * The header for our theme
 *
 * @package WooSingle
 */

if (!defined("ABSPATH")) {
    exit();
} ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo("charset"); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a class="skip-link" href="#primary"><?php esc_html_e("Skip to content", "woosingle"); ?></a>

    <header class="header">
        <div class="container">
            <div class="header__inner">
                <?php
                if (has_custom_logo()) {
                    echo get_custom_logo();
                } else {
                    echo '<a href="' . esc_url(home_url("/")) . '" class="header__logo">' . esc_html(get_bloginfo("name")) . '</a>';
                }
                ?>

                <nav class="header__nav">
                    <?php wp_nav_menu([
                        "theme_location" => "primary",
                        "menu_class" => "header__menu",
                        "container" => false,
                        "fallback_cb" => false,
                    ]); ?>

                    <div class="header__cart" id="header-cart" role="button" aria-label="<?php esc_attr_e("Shopping cart", "woosingle"); ?>">
                        <svg class="header__cart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <span class="header__cart-count" id="cart-count"><?php echo esc_html(woosingle_get_cart_count()); ?></span>
                    </div>

                    <div class="header__auth-wrapper" id="header-auth-wrapper" style="display: none;">
                        <a href="#" class="header__auth header__auth--logged" id="header-auth" role="button" aria-label="<?php esc_attr_e(
                            "Account",
                            "woosingle",
                        ); ?>">
                            <svg class="header__auth-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span class="header__auth-text"></span>
                            <svg class="header__auth-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </a>
                        <div class="header__auth-dropdown">
                            <a href="<?php echo esc_url(wc_get_account_endpoint_url("dashboard")); ?>" class="header__auth-dropdown-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <?php esc_html_e("My Account", "woosingle"); ?>
                            </a>
                            <a href="<?php echo esc_url(wc_get_account_endpoint_url("orders")); ?>" class="header__auth-dropdown-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                                <?php esc_html_e("Orders", "woosingle"); ?>
                            </a>
                            <hr class="header__auth-dropdown-divider">
                            <a href="<?php echo esc_url(
                                wp_logout_url(home_url()),
                            ); ?>" class="header__auth-dropdown-item header__auth-dropdown-item--logout js-logout">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <?php esc_html_e("Logout", "woosingle"); ?>
                            </a>
                        </div>
                    </div>

                    <a href="#" class="header__auth header__auth--guest" id="header-auth-guest" role="button" aria-label="<?php esc_attr_e(
                        "Login or Register",
                        "woosingle",
                    ); ?>" style="display: none;">
                        <svg class="header__auth-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10 17 15 12 10 7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                        <span class="header__auth-text"><?php esc_html_e("Login", "woosingle"); ?></span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main id="primary" class="site-main">
