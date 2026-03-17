<?php
/**
 * Hero section template part
 *
 * @package WooSingle
 */

$hero_title    = get_theme_mod( 'woosingle_hero_title', esc_html__( 'Lorem ipsum dolor sit amet consectetur', 'woosingle' ) );
$hero_subtitle = get_theme_mod( 'woosingle_hero_subtitle', esc_html__( 'Lorem ipsum dolor sit amet consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'woosingle' ) );
$hero_cta_text = get_theme_mod( 'woosingle_hero_cta_text', esc_html__( 'CTA Button', 'woosingle' ) );
$hero_cta_link = get_theme_mod( 'woosingle_hero_cta_link', '#products' );
?>

<section class="hero">
    <div class="hero-bg-circle"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                <?php echo esc_html( $hero_title ); ?>
            </h1>
            
            <?php if ( $hero_subtitle ) : ?>
                <p class="hero-desc"><?php echo esc_html( $hero_subtitle ); ?></p>
            <?php endif; ?>

            <div class="hero-buttons">
                <?php if ( $hero_cta_text ) : ?>
                    <a href="<?php echo esc_url( $hero_cta_link ); ?>" class="btn btn-primary">
                        <?php echo esc_html( $hero_cta_text ); ?>
                    </a>
                <?php endif; ?>
                
                <a href="#case-studies" class="btn btn-outline">
                    <?php esc_html_e( 'Explore', 'woosingle' ); ?>
                </a>
            </div>
        </div>

        <div class="hero-graphics">
            <div class="glass-card glass-card-1">
                <div class="dots">
                    <span class="dot red"></span>
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                </div>
                <div class="bar-row">
                    <div class="bar-icon"></div>
                    <div class="bar-line bar-line-1"></div>
                    <span class="bar-text">80%</span>
                </div>
                <div class="bar-row">
                    <div class="bar-icon"></div>
                    <div class="bar-line bar-line-2"></div>
                    <span class="bar-text">30%</span>
                </div>
                <div class="bar-row">
                    <div class="bar-icon"></div>
                    <div class="bar-line bar-line-3"></div>
                    <span class="bar-text">100%</span>
                </div>
                <div class="bar-row" style="margin-bottom: 0">
                    <div class="bar-icon"></div>
                    <div class="bar-line bar-line-4"></div>
                    <span class="bar-text">75%</span>
                </div>
            </div>

            <div class="glass-card glass-card-2">
                <div class="dots">
                    <span class="dot red"></span>
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                </div>
                <div class="columns">
                    <div class="col-bar" style="height: 60%; background-color: #0dbbfc"></div>
                    <div class="col-bar" style="height: 40%; background-color: #0dbbfc"></div>
                    <div class="col-bar" style="height: 100%; background-color: #95abbc"></div>
                    <div class="col-bar" style="height: 80%; background-color: #0dbbfc"></div>
                    <div class="col-bar" style="height: 50%; background-color: #0dbbfc"></div>
                    <div class="col-bar" style="height: 70%; background-color: #0dbbfc"></div>
                </div>
            </div>

            <div class="glass-card glass-card-3">
                <div class="dots">
                    <span class="dot red"></span>
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                </div>
                <div style="display: flex; gap: 1.5rem; align-items: center">
                    <div style="display: flex; flex-direction: column; gap: 0.75rem; flex: 1">
                        <div class="bar-line" style="width: 40px; background-color: #95abbc"></div>
                        <div class="bar-line" style="width: 60px; background-color: #95abbc"></div>
                        <div class="bar-line" style="width: 50px; background-color: #95abbc"></div>
                    </div>
                    <div class="circle-chart">
                        <svg viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="40" stroke="#0a2640"></circle>
                            <circle cx="50" cy="50" r="40" stroke="#0dbbfc" stroke-dasharray="251.2" stroke-dashoffset="180"></circle>
                            <circle cx="50" cy="50" r="40" stroke="#69e6a6" stroke-dasharray="251.2" stroke-dashoffset="200" transform="rotate(90 50 50)"></circle>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
