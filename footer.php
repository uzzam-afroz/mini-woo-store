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
            <div class="footer__inner">
                <div class="footer__brand">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer__logo">
                        <?php
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                            bloginfo( 'name' );
                        }
                        ?>
                    </a>
                    <p class="footer__copyright">
                        <?php
                        printf(
                            esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'woosingle' ),
                            date( 'Y' ),
                            get_bloginfo( 'name' )
                        );
                        ?>
                    </p>
                </div>

                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'footer__links',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ) );
                ?>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>

</body>
</html>
