<?php
/**
 * Cart modal template part (AJAX loaded)
 *
 * @package WooSingle
 */
?>

<div class="modal cart-modal" id="cart-modal" role="dialog" aria-modal="true" aria-labelledby="cart-modal-title">
    <div class="modal__content">
        <button class="modal__close" aria-label="<?php esc_attr_e( 'Close modal', 'woosingle' ); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="modal__body">
            <div class="cart-modal__header">
                <h2 id="cart-modal-title" class="cart-modal__title"><?php esc_html_e( 'Your Cart', 'woosingle' ); ?></h2>
            </div>
            <div class="cart-modal__items" id="cart-items">
                <div class="loading"></div>
            </div>
            <div class="cart-modal__total">
                <span><?php esc_html_e( 'Total:', 'woosingle' ); ?></span>
                <span id="cart-total">$0.00</span>
            </div>
            <div class="cart-modal__actions">
                <button class="cart-modal__btn cart-modal__btn--checkout" id="checkout-btn">
                    <?php esc_html_e( 'Checkout', 'woosingle' ); ?>
                </button>
            </div>
        </div>
    </div>
</div>
