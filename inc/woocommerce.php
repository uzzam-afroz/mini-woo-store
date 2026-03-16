<?php
/**
 * WooCommerce customizations
 *
 * @package WooSingle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

/**
 * Remove default WooCommerce hooks we don't need
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );

/**
 * Change number of products per row
 */
function woosingle_products_per_row() {
    return 4;
}
add_filter( 'loop_shop_columns', 'woosingle_products_per_row' );

/**
 * Change number of products per page
 */
function woosingle_products_per_page() {
    return 10;
}
add_filter( 'loop_shop_per_page', 'woosingle_products_per_page', 20 );

/**
 * Add product to cart with quantity in URL
 */
function woosingle_add_to_cart_action() {
    if ( isset( $_GET['add-to-cart'] ) && is_callable( 'WC' ) ) {
        $product_id = absint( $_GET['add-to-cart'] );
        $quantity   = isset( $_GET['quantity'] ) ? absint( $_GET['quantity'] ) : 1;

        if ( $product_id && WC()->cart ) {
            WC()->cart->add_to_cart( $product_id, $quantity );
        }
    }
}
add_action( 'template_redirect', 'woosingle_add_to_cart_action' );

/**
 * Ensure cart is updated via AJAX
 */
function woosingle_add_to_cart_fragments( $fragments ) {
    ob_start();
    ?>
    <span class="header__cart-count" id="cart-count">
        <?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?>
    </span>
    <?php
    $fragments['#cart-count'] = ob_get_clean();

    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'woosingle_add_to_cart_fragments' );

/**
 * Disable WooCommerce AJAX on archives (we handle it ourselves)
 */
function woosingle_disable_ajax_on_archives() {
    return false;
}
add_filter( 'woocommerce_cart_redirect_after_error', '__return_false' );

/**
 * Customize add to cart text
 */
function woosingle_add_to_cart_text( $text, $product ) {
    if ( ! $product->is_in_stock() ) {
        return esc_html__( 'Out of stock', 'woosingle' );
    }
    return esc_html__( 'Add to Cart', 'woosingle' );
}
add_filter( 'woocommerce_product_add_to_cart_text', 'woosingle_add_to_cart_text', 10, 2 );
add_filter( 'woocommerce_product_single_add_to_cart_text', 'woosingle_add_to_cart_text', 10, 2 );

/**
 * Placeholder image
 */
function woosingle_placeholder_img( $image, $size ) {
    if ( empty( $image ) ) {
        return '<div class="woocommerce-placeholder woocommerce-placeholder--' . esc_attr( $size ) . '"></div>';
    }
    return $image;
}
add_filter( 'woocommerce_placeholder_img', 'woosingle_placeholder_img', 10, 2 );

/**
 * Remove checkout login form
 */
function woosingle_remove_checkout_login() {
    remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
}
add_action( 'woocommerce_before_checkout_form', 'woosingle_remove_checkout_login', 1 );

/**
 * Remove order notes
 */
function woosingle_remove_order_notes() {
    add_filter( 'woocommerce_enable_order_notes_field', '__return_false' );
}
add_action( 'woocommerce_before_checkout_form', 'woosingle_remove_order_notes', 1 );
