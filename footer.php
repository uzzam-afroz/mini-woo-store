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
                        <span class="footer-logo-icon">
                            <div></div>
                            <div></div>
                        </span>
                        <?php
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                            bloginfo( 'name' );
                        }
                        ?>
                    </a>
                    <p class="footer-text">
                        <?php esc_html_e( 'Social media validation business model canvas graphical user interface launch party creative facebook iPad twitter.', 'woosingle' ); ?>
                    </p>
                </div>

                <div class="footer-links-wrapper">
                    <div class="footer-col">
                        <h4><?php esc_html_e( 'Landings', 'woosingle' ); ?></h4>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Products</a></li>
                            <li><a href="#">Services</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4><?php esc_html_e( 'Company', 'woosingle' ); ?></h4>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Careers <span class="badge">Hiring!</span></a></li>
                            <li><a href="#">Services</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4><?php esc_html_e( 'Resources', 'woosingle' ); ?></h4>
                        <ul>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Products</a></li>
                            <li><a href="#">Services</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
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
        </div>
    </footer>

    <?php wp_footer(); ?>

</body>
</html>
