<?php
/**
 * The main template file
 *
 * Single-page layout: Hero → Products → Case Studies → FAQs
 *
 * @package WooSingle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

    <?php
    get_template_part( 'template-parts/hero' );
    get_template_part( 'template-parts/products-slider' );
    get_template_part( 'template-parts/case-studies' );
    get_template_part( 'template-parts/faqs' );
    ?>

    <?php
    get_template_part( 'template-parts/product-modal' );
    get_template_part( 'template-parts/cart-modal' );
    get_template_part( 'template-parts/checkout-modal' );
    get_template_part( 'template-parts/auth-modal' );
    ?>

    <div class="notification" id="notification"></div>

<?php
get_footer();
