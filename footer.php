<?php
/**
 * The footer for our theme
 *
 * @package WooSingle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
                        <?php
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                        ?>
                            <span class="footer-logo-icon">
                                <div></div>
                                <div></div>
                            </span>
                            <?php
                            bloginfo( 'name' );
                        }
                        ?>
                    </a>
                    <p class="footer-text">
                        <?php esc_html_e( 'Social media validation business model canvas graphical user interface launch party creative facebook iPad twitter.', 'woosingle' ); ?>
                    </p>
                    <p class="footer-copyright">
                        <?php
                        printf(
                            esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'woosingle' ),
                            date( 'Y' ),
                            get_bloginfo( 'name' )
                        );
                        ?>
                    </p>
                </div>

                <div class="footer-links-wrapper">
                    <div class="footer-col">
                        <h4><?php esc_html_e( 'Store', 'woosingle' ); ?></h4>
                        <ul>
                            <li><a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php esc_html_e( 'Shop', 'woosingle' ); ?></a></li>
                            <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'woosingle' ); ?></a></li>
                            <li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'woosingle' ); ?></a></li>
                            <li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'dashboard' ) ); ?>"><?php esc_html_e( 'My Account', 'woosingle' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>"><?php esc_html_e( 'Wishlist', 'woosingle' ); ?></a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4><?php esc_html_e( 'Quick Links', 'woosingle' ); ?></h4>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'woosingle' ); ?></a></li>
                            <?php
                            $about_page = get_page_by_path( 'about' );
                            if ( $about_page ) :
                            ?>
                                <li><a href="#" class="js-content-modal" data-content-type="page" data-content-id="<?php echo esc_attr( $about_page->ID ); ?>"><?php esc_html_e( 'About', 'woosingle' ); ?></a></li>
                            <?php endif; ?>
                            <?php
                            $blog_page_id = get_option( 'page_for_posts' );
                            if ( $blog_page_id ) :
                            ?>
                                <li><a href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>"><?php esc_html_e( 'Blog', 'woosingle' ); ?></a></li>
                            <?php endif; ?>
                            <?php
                            $contact_page = get_page_by_path( 'contact' );
                            if ( $contact_page ) :
                            ?>
                                <li><a href="#" class="js-content-modal" data-content-type="page" data-content-id="<?php echo esc_attr( $contact_page->ID ); ?>"><?php esc_html_e( 'Contact', 'woosingle' ); ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4><?php esc_html_e( 'Legal', 'woosingle' ); ?></h4>
                        <ul>
                            <?php
                            $terms_page = get_page_by_path( 'terms-and-conditions' );
                            if ( ! $terms_page ) {
                                $terms_page = get_page_by_path( 'terms' );
                            }
                            if ( $terms_page ) :
                            ?>
                                <li><a href="#" class="js-content-modal" data-content-type="page" data-content-id="<?php echo esc_attr( $terms_page->ID ); ?>"><?php esc_html_e( 'Terms & Conditions', 'woosingle' ); ?></a></li>
                            <?php endif; ?>
                            <?php
                            $privacy_page_id = (int) get_option( 'wp_page_for_privacy_policy' );
                            if ( $privacy_page_id ) :
                            ?>
                                <li><a href="#" class="js-content-modal" data-content-type="page" data-content-id="<?php echo esc_attr( $privacy_page_id ); ?>"><?php esc_html_e( 'Privacy Policy', 'woosingle' ); ?></a></li>
                            <?php endif; ?>
                            <?php
                            $refund_page = get_page_by_path( 'refund-policy' );
                            if ( ! $refund_page ) {
                                $refund_page = get_page_by_path( 'returns-policy' );
                            }
                            if ( $refund_page ) :
                            ?>
                                <li><a href="#" class="js-content-modal" data-content-type="page" data-content-id="<?php echo esc_attr( $refund_page->ID ); ?>"><?php esc_html_e( 'Refund Policy', 'woosingle' ); ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>

</body>
</html>
