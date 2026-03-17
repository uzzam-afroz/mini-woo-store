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
    get_template_part( 'template-parts/logo-wall' );
    get_template_part( 'template-parts/products-slider' );
    get_template_part( 'template-parts/case-studies' );
    get_template_part( 'template-parts/cta' );
    get_template_part( 'template-parts/faqs' );
    ?>

    <div class="notification" id="notification"></div>

<?php
get_footer();
