<?php
/**
 * Case Studies template part
 *
 * @package WooSingle
 */

$case_studies = new WP_Query( array(
    'post_type'      => 'case_study',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
) );
?>

<section class="case-studies" id="case-studies">
    <div class="container">
        <div class="case-studies__header">
            <span class="products__label"><?php esc_html_e( 'Case Studies', 'woosingle' ); ?></span>
            <h2 class="products__title"><?php esc_html_e( 'Success Stories', 'woosingle' ); ?></h2>
            <p class="products__subtitle"><?php esc_html_e( 'See how our products have helped our clients achieve their goals.', 'woosingle' ); ?></p>
        </div>

        <div class="case-studies__grid">
            <?php if ( $case_studies->have_posts() ) : ?>
                <?php while ( $case_studies->have_posts() ) : $case_studies->the_post(); ?>
                    <article class="case-study-card">
                        <div class="case-study-card__image-wrapper">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'case-study-card__image' ) ); ?>
                            <?php else : ?>
                                <div class="case-study-card__image"></div>
                            <?php endif; ?>
                            
                            <?php
                            $categories = get_the_terms( get_the_ID(), 'case_study_category' );
                            if ( $categories && ! is_wp_error( $categories ) ) :
                                $category = reset( $categories );
                            ?>
                                <span class="case-study-card__category"><?php echo esc_html( $category->name ); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="case-study-card__content">
                            <h3 class="case-study-card__title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <p class="case-study-card__excerpt">
                                <?php echo esc_html( get_the_excerpt() ); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="case-study-card__link">
                                <?php esc_html_e( 'Read More', 'woosingle' ); ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p><?php esc_html_e( 'No case studies found.', 'woosingle' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
