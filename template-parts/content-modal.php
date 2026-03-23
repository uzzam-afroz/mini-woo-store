<?php
/**
 * Content modal template part (generic for pages, case studies, etc.)
 *
 * @package WooSingle
 */
?>

<div class="modal content-modal" id="content-modal" role="dialog" aria-modal="true">
    <div class="modal__content modal__content--wide">
        <button class="modal__close" aria-label="<?php esc_attr_e( 'Close modal', 'woosingle' ); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="modal__body" id="content-modal-body">
            <div class="loading"></div>
        </div>
    </div>
</div>
