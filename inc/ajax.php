<?php
/**
 * AJAX Handlers
 *
 * @package WooSingle
 */

if (!defined("ABSPATH")) {
    exit();
}

/**
 * Get product for quick view modal
 */
function woosingle_ajax_get_product()
{
    check_ajax_referer("woosingle_nonce", "security");

    $product_id = isset($_POST["product_id"]) ? absint($_POST["product_id"]) : 0;

    if (!$product_id) {
        wp_send_json_error(["message" => esc_html__("Invalid product ID", "woosingle")]);
        wp_die();
    }

    $product = wc_get_product($product_id);

    if (!$product) {
        wp_send_json_error(["message" => esc_html__("Product not found", "woosingle")]);
        wp_die();
    }

    ob_start();
    ?>
    <div class="product-quick-view">
        <div class="product-quick-view__image">
            <?php if ($product->get_image_id()): ?>
                <img
                    src="<?php echo esc_url(wp_get_attachment_image_url($product->get_image_id(), "large")); ?>"
                    alt="<?php echo esc_attr($product->get_name()); ?>"
                >
            <?php endif; ?>
        </div>
        <div class="product-quick-view__details">
            <h2 id="product-modal-title"><?php echo esc_html($product->get_name()); ?></h2>
            <div class="product-quick-view__price">
                <?php echo wp_kses_post($product->get_price_html()); ?>
            </div>
            <div class="product-quick-view__description">
                <?php echo wp_kses_post($product->get_description()); ?>
            </div>

            <?php if ($product->is_type("simple")): ?>
                <form class="product-quick-view__form" method="post">
                    <input type="hidden" name="product_id" value="<?php echo esc_attr($product->get_id()); ?>">
                    <?php if ($product->is_in_stock()): ?>
                        <div class="product-quick-view__quantity">
                            <label><?php esc_html_e("Quantity:", "woosingle"); ?></label>
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn js-modal-quantity" data-action="decrease">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                </button>
                                <span class="quantity-value" data-max="<?php echo esc_attr($product->get_stock_quantity() ? $product->get_stock_quantity() : 10); ?>">1</span>
                                <button type="button" class="quantity-btn js-modal-quantity" data-action="increase">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button
                            type="submit"
                            class="product-quick-view__add-to-cart"
                        >
                            <?php esc_html_e("Add to Cart", "woosingle"); ?>
                        </button>
            <?php else: ?>
                        <p class="out-of-stock"><?php esc_html_e("Out of stock", "woosingle"); ?></p>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <?php
    $html = ob_get_clean();

    wp_send_json_success([
        "html" => $html,
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_get_product", "woosingle_ajax_get_product");
add_action("wp_ajax_nopriv_woosingle_get_product", "woosingle_ajax_get_product");

/**
 * Add to cart via AJAX
 */
function woosingle_ajax_add_to_cart()
{
    check_ajax_referer("woosingle_nonce", "security");

    $product_id = isset($_POST["product_id"]) ? absint($_POST["product_id"]) : 0;
    $quantity = isset($_POST["quantity"]) ? absint($_POST["quantity"]) : 1;

    if (!$product_id) {
        wp_send_json_error(["message" => esc_html__("Invalid product ID. Please try again.", "woosingle")]);
        wp_die();
    }

    $product = wc_get_product($product_id);

    if (!$product) {
        wp_send_json_error(["message" => esc_html__("Product not found", "woosingle")]);
        wp_die();
    }

    $passed_validation = apply_filters("woocommerce_add_to_cart_validation", true, $product_id, $quantity);

    if (!$passed_validation) {
        wp_send_json_error(["message" => esc_html__("Validation failed", "woosingle")]);
        wp_die();
    }

    $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity);

    if ($cart_item_key) {
        wp_send_json_success([
            "message" => esc_html__("Product added to cart", "woosingle"),
            "cart_key" => $cart_item_key,
            "cart_count" => WC()->cart->get_cart_contents_count(),
        ]);
    } else {
        wp_send_json_error(["message" => esc_html__("Failed to add product to cart", "woosingle")]);
    }

    wp_die();
}
add_action("wp_ajax_woosingle_add_to_cart", "woosingle_ajax_add_to_cart");
add_action("wp_ajax_nopriv_woosingle_add_to_cart", "woosingle_ajax_add_to_cart");

/**
 * Get cart contents via AJAX
 */
function woosingle_ajax_get_cart()
{
    check_ajax_referer("woosingle_nonce", "security");

    ob_start();
    ?>
    <?php if (WC()->cart->is_empty()): ?>
        <p class="cart-empty"><?php esc_html_e("Your cart is empty", "woosingle"); ?></p>
    <?php else: ?>
        <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item): ?>
            <?php
            $_product = apply_filters("woocommerce_cart_item_product", $cart_item["data"], $cart_item, $cart_item_key);
            $product_name = apply_filters("woocommerce_cart_item_name", $_product->get_name(), $cart_item, $cart_item_key);
            ?>
            <div class="cart-modal__item" data-cart-key="<?php echo esc_attr($cart_item_key); ?>">
                <?php if ($_product->get_image_id()): ?>
                    <img
                        src="<?php echo esc_url(wp_get_attachment_image_url($_product->get_image_id(), "thumbnail")); ?>"
                        alt="<?php echo esc_attr($product_name); ?>"
                        class="cart-modal__item-image"
                    >
                <?php else: ?>
                    <div class="cart-modal__item-image"></div>
                <?php endif; ?>
                <div class="cart-modal__item-details">
                    <h4 class="cart-modal__item-title"><?php echo esc_html($product_name); ?></h4>
                    <span class="cart-modal__item-price">
                        <?php echo wp_kses_post(WC()->cart->get_product_price($_product)); ?>
                    </span>
                    <div class="cart-modal__item-quantity">
                        <button class="quantity-btn quantity-btn--minus js-quantity-update" data-cart-key="<?php echo esc_attr(
                            $cart_item_key,
                        ); ?>" data-action="decrease">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </button>
                        <span class="quantity-value"><?php echo esc_html($cart_item["quantity"]); ?></span>
                        <button class="quantity-btn quantity-btn--plus js-quantity-update" data-cart-key="<?php echo esc_attr(
                            $cart_item_key,
                        ); ?>" data-action="increase">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </button>
                    </div>
                </div>
                <button
                    class="cart-modal__item-remove js-remove-from-cart"
                    data-cart-key="<?php echo esc_attr($cart_item_key); ?>"
                    aria-label="<?php esc_attr_e("Remove item", "woosingle"); ?>"
                >
                    <span>&times;</span> <span class="remove-text"><?php esc_html_e("Remove", "woosingle"); ?></span>
                </button>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php
    $html = ob_get_clean();

    $total = WC()->cart->get_cart_total();
    $count = WC()->cart->get_cart_contents_count();

    wp_send_json_success([
        "html" => $html,
        "total" => wp_kses_post($total),
        "count" => $count,
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_get_cart", "woosingle_ajax_get_cart");
add_action("wp_ajax_nopriv_woosingle_get_cart", "woosingle_ajax_get_cart");

/**
 * Remove item from cart via AJAX
 */
function woosingle_ajax_remove_from_cart()
{
    check_ajax_referer("woosingle_nonce", "security");

    $cart_item_key = isset($_POST["cart_key"]) ? sanitize_text_field(wp_unslash($_POST["cart_key"])) : "";

    if (!$cart_item_key || !WC()->cart->get_cart_item($cart_item_key)) {
        wp_send_json_error(["message" => esc_html__("Invalid cart item", "woosingle")]);
        wp_die();
    }

    WC()->cart->remove_cart_item($cart_item_key);

    wp_send_json_success([
        "message" => esc_html__("Item removed from cart", "woosingle"),
        "cart_count" => WC()->cart->get_cart_contents_count(),
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_remove_from_cart", "woosingle_ajax_remove_from_cart");
add_action("wp_ajax_nopriv_woosingle_remove_from_cart", "woosingle_ajax_remove_from_cart");

/**
 * Update cart item quantity via AJAX
 */
function woosingle_ajax_update_cart_quantity()
{
    check_ajax_referer("woosingle_nonce", "security");

    $cart_item_key = isset($_POST["cart_key"]) ? sanitize_text_field(wp_unslash($_POST["cart_key"])) : "";
    $quantity = isset($_POST["quantity"]) ? absint($_POST["quantity"]) : 1;

    if (!$cart_item_key || !WC()->cart->get_cart_item($cart_item_key)) {
        wp_send_json_error(["message" => esc_html__("Invalid cart item", "woosingle")]);
        wp_die();
    }

    if ($quantity <= 0) {
        WC()->cart->remove_cart_item($cart_item_key);
        wp_send_json_success([
            "message" => esc_html__("Item removed from cart", "woosingle"),
            "cart_count" => WC()->cart->get_cart_contents_count(),
        ]);
    } else {
        WC()->cart->set_quantity($cart_item_key, $quantity);
        wp_send_json_success([
            "message" => esc_html__("Cart updated", "woosingle"),
            "cart_count" => WC()->cart->get_cart_contents_count(),
        ]);
    }

    wp_die();
}
add_action("wp_ajax_woosingle_update_cart_quantity", "woosingle_ajax_update_cart_quantity");
add_action("wp_ajax_nopriv_woosingle_update_cart_quantity", "woosingle_ajax_update_cart_quantity");

/**
 * Get checkout form via AJAX
 */
function woosingle_ajax_get_checkout()
{
    check_ajax_referer("woosingle_nonce", "security");

    if (WC()->cart->is_empty()) {
        wp_send_json_error(["message" => esc_html__("Your cart is empty", "woosingle")]);
        wp_die();
    }

    ob_start();
    ?>
    <h2 id="checkout-modal-title"><?php esc_html_e("Checkout", "woosingle"); ?></h2>
    <form class="checkout-modal__form" id="checkout-form">
        <div class="checkout-modal__field">
            <label for="billing_first_name"><?php esc_html_e("First Name", "woosingle"); ?> *</label>
            <input type="text" name="billing_first_name" id="billing_first_name" required>
        </div>
        <div class="checkout-modal__field">
            <label for="billing_last_name"><?php esc_html_e("Last Name", "woosingle"); ?> *</label>
            <input type="text" name="billing_last_name" id="billing_last_name" required>
        </div>
        <div class="checkout-modal__field">
            <label for="billing_email"><?php esc_html_e("Email", "woosingle"); ?> *</label>
            <input type="email" name="billing_email" id="billing_email" required>
        </div>
        <div class="checkout-modal__field">
            <label for="billing_phone"><?php esc_html_e("Phone", "woosingle"); ?></label>
            <input type="tel" name="billing_phone" id="billing_phone">
        </div>
        <div class="checkout-modal__field">
            <label for="billing_address_1"><?php esc_html_e("Address", "woosingle"); ?> *</label>
            <input type="text" name="billing_address_1" id="billing_address_1" required>
        </div>
        <div class="checkout-modal__field">
            <label for="billing_city"><?php esc_html_e("City", "woosingle"); ?> *</label>
            <input type="text" name="billing_city" id="billing_city" required>
        </div>
        <div class="checkout-modal__field">
            <label for="billing_postcode"><?php esc_html_e("Postcode", "woosingle"); ?> *</label>
            <input type="text" name="billing_postcode" id="billing_postcode" required>
        </div>

        <h3><?php esc_html_e("Your Order", "woosingle"); ?></h3>
        <div class="checkout-modal__order-review">
            <?php do_action("woocommerce_checkout_order_review"); ?>
        </div>

        <button type="submit" class="cart-modal__btn cart-modal__btn--checkout checkout-modal__submit">
            <?php esc_html_e("Place Order", "woosingle"); ?>
        </button>
    </form>
    <?php
    $html = ob_get_clean();

    wp_send_json_success([
        "html" => $html,
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_get_checkout", "woosingle_ajax_get_checkout");
add_action("wp_ajax_nopriv_woosingle_get_checkout", "woosingle_ajax_get_checkout");

/**
 * Process checkout via AJAX (simplified - redirects to payment)
 */
function woosingle_ajax_process_checkout()
{
    check_ajax_referer("woosingle_nonce", "security");

    if (WC()->cart->is_empty()) {
        wp_send_json_error(["message" => esc_html__("Your cart is empty", "woosingle")]);
        wp_die();
    }

    $posted_data = isset($_POST["data"]) ? json_decode(sanitize_text_field(wp_unslash($_POST["data"])), true) : [];

    if (empty($posted_data)) {
        wp_send_json_error(["message" => esc_html__("Invalid form data", "woosingle")]);
        wp_die();
    }

    WC()->checkout()->process_checkout();

    wp_send_json_success([
        "message" => esc_html__("Order processed successfully", "woosingle"),
        "redirect" => wc_get_checkout_url(),
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_process_checkout", "woosingle_ajax_process_checkout");
add_action("wp_ajax_nopriv_woosingle_process_checkout", "woosingle_ajax_process_checkout");

/**
 * Update cart count in header
 */
function woosingle_ajax_update_cart_count()
{
    check_ajax_referer("woosingle_nonce", "security");

    $count = WC()->cart->get_cart_contents_count();

    wp_send_json_success([
        "count" => $count,
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_update_cart_count", "woosingle_ajax_update_cart_count");
add_action("wp_ajax_nopriv_woosingle_update_cart_count", "woosingle_ajax_update_cart_count");

/**
 * Get auth status via AJAX
 */
function woosingle_ajax_get_auth_status()
{
    check_ajax_referer("woosingle_nonce", "security");

    $user = wp_get_current_user();

    if (is_user_logged_in()) {
        wp_send_json_success([
            "logged_in" => true,
            "user" => [
                "id" => $user->ID,
                "email" => $user->user_email,
                "username" => $user->user_login,
                "display_name" => $user->display_name,
            ],
        ]);
    } else {
        wp_send_json_success([
            "logged_in" => false,
        ]);
    }

    wp_die();
}
add_action("wp_ajax_woosingle_get_auth_status", "woosingle_ajax_get_auth_status");
add_action("wp_ajax_nopriv_woosingle_get_auth_status", "woosingle_ajax_get_auth_status");

/**
 * AJAX Login
 */
function woosingle_ajax_login()
{
    check_ajax_referer("woosingle_nonce", "security");

    $credentials = [];

    if (isset($_POST["username"]) && isset($_POST["password"])) {
        $username = sanitize_text_field(wp_unslash($_POST["username"]));
        $password = $_POST["password"];

        if (is_email($username)) {
            $credentials["user_login"] = $username;
        } else {
            $credentials["user_login"] = $username;
        }

        $credentials["user_password"] = $password;
        $credentials["remember"] = isset($_POST["remember"]) && $_POST["remember"] === "true";

        $user = wp_signon($credentials, false);

        if (is_wp_error($user)) {
            wp_send_json_error([
                "message" => $user->get_error_message(),
            ]);
        } else {
            wp_send_json_success([
                "message" => esc_html__("Login successful", "woosingle"),
                "user" => [
                    "id" => $user->ID,
                    "email" => $user->user_email,
                    "username" => $user->user_login,
                    "display_name" => $user->display_name,
                ],
            ]);
        }
    } else {
        wp_send_json_error([
            "message" => esc_html__("Username and password are required", "woosingle"),
        ]);
    }

    wp_die();
}
add_action("wp_ajax_woosingle_login", "woosingle_ajax_login");
add_action("wp_ajax_nopriv_woosingle_login", "woosingle_ajax_login");

/**
 * AJAX Registration
 */
function woosingle_ajax_register()
{
    check_ajax_referer("woosingle_nonce", "security");

    if (!get_option("users_can_register")) {
        wp_send_json_error([
            "message" => esc_html__("Registration is currently disabled", "woosingle"),
        ]);
        wp_die();
    }

    $email = isset($_POST["email"]) ? sanitize_email(wp_unslash($_POST["email"])) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $username = isset($_POST["username"]) ? sanitize_user(wp_unslash($_POST["username"])) : "";

    if (!$email || !is_email($email)) {
        wp_send_json_error([
            "message" => esc_html__("Please enter a valid email address", "woosingle"),
        ]);
        wp_die();
    }

    if (email_exists($email)) {
        wp_send_json_error([
            "message" => esc_html__("An account with this email already exists", "woosingle"),
        ]);
        wp_die();
    }

    if (!$username) {
        $username = explode("@", $email);
        $username = sanitize_user($username[0]);
        $username = wp_unique_username($username);
    } elseif (username_exists($username)) {
        wp_send_json_error([
            "message" => esc_html__("This username is already taken", "woosingle"),
        ]);
        wp_die();
    }

    if (!$password || strlen($password) < 6) {
        wp_send_json_error([
            "message" => esc_html__("Password must be at least 6 characters", "woosingle"),
        ]);
        wp_die();
    }

    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        wp_send_json_error([
            "message" => $user_id->get_error_message(),
        ]);
        wp_die();
    }

    wp_update_user([
        "ID" => $user_id,
        "role" => "customer",
    ]);

    update_user_meta($user_id, "first_name", "");
    update_user_meta($user_id, "last_name", "");

    $credentials = [
        "user_login" => $username,
        "user_password" => $password,
        "remember" => true,
    ];

    $user = wp_signon($credentials, false);

    if (is_wp_error($user)) {
        wp_send_json_success([
            "message" => esc_html__("Registration successful. Please log in.", "woosingle"),
        ]);
    } else {
        wp_send_json_success([
            "message" => esc_html__("Registration successful", "woosingle"),
            "user" => [
                "id" => $user->ID,
                "email" => $user->user_email,
                "username" => $user->user_login,
                "display_name" => $user->display_name,
            ],
        ]);
    }

    wp_die();
}
add_action("wp_ajax_woosingle_register", "woosingle_ajax_register");
add_action("wp_ajax_nopriv_woosingle_register", "woosingle_ajax_register");

/**
 * AJAX Logout
 */
function woosingle_ajax_logout()
{
    check_ajax_referer("woosingle_nonce", "security");

    wp_logout();

    wp_send_json_success([
        "message" => esc_html__("Logged out successfully", "woosingle"),
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_logout", "woosingle_ajax_logout");

/**
 * Refresh nonce after auth changes - returns new nonce without verification
 */
function woosingle_ajax_refresh_nonce()
{
    wp_send_json_success([
        "nonce" => wp_create_nonce("woosingle_nonce"),
    ]);

    wp_die();
}
add_action("wp_ajax_woosingle_refresh_nonce", "woosingle_ajax_refresh_nonce");
add_action("wp_ajax_nopriv_woosingle_refresh_nonce", "woosingle_ajax_refresh_nonce");

/**
 * Get content for modal (pages, case studies, etc.)
 */
function woosingle_ajax_get_content_modal()
{
    check_ajax_referer("woosingle_nonce", "security");

    $type = isset($_POST["type"]) ? sanitize_text_field(wp_unslash($_POST["type"])) : "page";
    $id = isset($_POST["id"]) ? absint($_POST["id"]) : 0;

    if (!$id) {
        wp_send_json_error(["message" => esc_html__("Invalid content ID", "woosingle")]);
        wp_die();
    }

    $post = get_post($id);

    if (!$post || $post->post_status !== "publish") {
        wp_send_json_error(["message" => esc_html__("Content not found", "woosingle")]);
        wp_die();
    }

    ob_start();
    ?>
    <div class="content-modal__header">
        <?php if (has_post_thumbnail($post->ID)): ?>
            <div class="content-modal__image">
                <?php echo get_the_post_thumbnail($post->ID, "large", ["class" => "content-modal__img"]); ?>
            </div>
        <?php endif; ?>
        <h2 class="content-modal__title"><?php echo esc_html($post->post_title); ?></h2>
    </div>
    <div class="content-modal__content">
        <?php echo wp_kses_post(apply_filters("the_content", $post->post_content)); ?>
    </div>
    <?php if ($type === "page"): ?>
        <div class="content-modal__footer">
            <a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="content-modal__link">
                <?php esc_html_e("View Full Page", "woosingle"); ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    <?php endif; ?>
    <?php
    $html = ob_get_clean();

    wp_send_json_success(["html" => $html]);
    wp_die();
}
add_action("wp_ajax_woosingle_get_content_modal", "woosingle_ajax_get_content_modal");
add_action("wp_ajax_nopriv_woosingle_get_content_modal", "woosingle_ajax_get_content_modal");

