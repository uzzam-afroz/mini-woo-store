<?php
/**
 * CTA section template part
 *
 * @package WooSingle
 */
?>

<section class="cta">
    <div class="container">
        <div class="cta-box">
            <div class="cta-circle"></div>
            <div class="cta-content">
                <h2 class="cta-title">
                    <?php esc_html_e( 'An enterprise template to ramp up your company website', 'woosingle' ); ?>
                </h2>
                <form class="cta-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing!');">
                    <input type="email" class="cta-input" placeholder="Your email address..." required>
                    <button type="submit" class="cta-btn">
                        <?php esc_html_e( 'Start Now', 'woosingle' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
