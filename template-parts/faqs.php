<?php
/**
 * FAQs template part
 *
 * @package WooSingle
 */

$faqs = new WP_Query( array(
    'post_type'      => 'faq',
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
) );
?>

<section class="faqs" id="faqs">
    <div class="container">
        <div class="faqs__header">
            <span class="products__label"><?php esc_html_e( 'FAQ', 'woosingle' ); ?></span>
            <h2 class="products__title"><?php esc_html_e( 'Frequently Asked Questions', 'woosingle' ); ?></h2>
            <p class="products__subtitle"><?php esc_html_e( 'Find answers to common questions about our products and services.', 'woosingle' ); ?></p>
        </div>

        <div class="faqs__list">
            <?php if ( $faqs->have_posts() ) : ?>
                <?php while ( $faqs->have_posts() ) : $faqs->the_post(); ?>
                    <div class="faq-item">
                        <button 
                            class="faq-item__question" 
                            aria-expanded="false"
                            aria-controls="faq-answer-<?php echo esc_attr( get_the_ID() ); ?>"
                        >
                            <?php the_title(); ?>
                            <svg class="faq-item__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div 
                            class="faq-item__answer" 
                            id="faq-answer-<?php echo esc_attr( get_the_ID() ); ?>"
                        >
                            <div class="faq-item__answer-inner">
                                <?php the_content(); ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="faq-item">
                    <div class="faq-item__answer-inner">
                        <p><?php esc_html_e( 'No FAQs found. Add FAQs from the WordPress admin panel.', 'woosingle' ); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
