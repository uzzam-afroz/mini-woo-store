<?php
/**
 * Hero section template part
 *
 * @package WooSingle
 */

$hero_title    = get_theme_mod( 'woosingle_hero_title', esc_html__( 'Discover Our Collection', 'woosingle' ) );
$hero_subtitle = get_theme_mod( 'woosingle_hero_subtitle', esc_html__( 'Explore our carefully curated selection of premium products designed to elevate your lifestyle with quality and style.', 'woosingle' ) );
$hero_cta_text = get_theme_mod( 'woosingle_hero_cta_text', esc_html__( 'Shop Now', 'woosingle' ) );
$hero_cta_link = get_theme_mod( 'woosingle_hero_cta_link', '#products' );
?>

<section class="hero">
    <div class="container">
        <div class="hero__content">
            <span class="hero__badge">
                <span class="hero__badge-dot"></span>
                <?php esc_html_e( 'New Collection Available', 'woosingle' ); ?>
            </span>
            
            <h1 class="hero__title">
                <?php echo esc_html( $hero_title ); ?>
            </h1>
            
            <?php if ( $hero_subtitle ) : ?>
                <p class="hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
            <?php endif; ?>

            <div class="hero__cta-group">
                <?php if ( $hero_cta_text ) : ?>
                    <a href="<?php echo esc_url( $hero_cta_link ); ?>" class="hero__cta">
                        <?php echo esc_html( $hero_cta_text ); ?>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                <?php endif; ?>
                
                <a href="#case-studies" class="hero__cta hero__cta--secondary">
                    <?php esc_html_e( 'Learn More', 'woosingle' ); ?>
                </a>
            </div>

            <div class="hero__scroll">
                <span><?php esc_html_e( 'Scroll to explore', 'woosingle' ); ?></span>
                <svg class="hero__scroll-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>
        </div>
    </div>
</section>
