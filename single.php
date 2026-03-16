<?php
/**
 * Single post template
 *
 * @package WooSingle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

    <main id="primary" class="site-main">
        <div class="container">
            <?php
            while ( have_posts() ) :
                the_post();
            ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php
                        if ( is_singular() ) :
                            the_title( '<h1 class="entry-title">', '</h1>' );
                        else :
                            the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                        endif;
                        ?>

                        <div class="entry-meta">
                            <?php echo get_the_date(); ?>
                        </div>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="entry-thumbnail">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'woosingle' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>

                    <?php if ( is_singular() && ( comments_open() || get_comments_number() ) ) : ?>
                        <div class="comments-wrapper">
                            <?php comments_template(); ?>
                        </div>
                    <?php endif; ?>
                </article>

            <?php endwhile; ?>
        </div>
    </main>

<?php
get_footer();
