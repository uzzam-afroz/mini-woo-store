<?php
/**
 * Search template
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
            <header class="search-header">
                <h1 class="page-title">
                    <?php
                    printf( esc_html__( 'Search Results for: %s', 'woosingle' ), '<span>' . get_search_query() . '</span>' );
                    ?>
                </h1>
            </header>

            <?php if ( have_posts() ) : ?>
                <div class="search-posts">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                    ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <header class="entry-header">
                                <?php
                                the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                                ?>
                                <div class="entry-meta">
                                    <?php echo get_the_date(); ?>
                                </div>
                            </header>

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( 'Previous', 'woosingle' ),
                    'next_text' => __( 'Next', 'woosingle' ),
                ) );
                ?>

            <?php else : ?>
                <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'woosingle' ); ?></p>
                
                <?php get_search_form(); ?>
            <?php endif; ?>
        </div>
    </main>

<?php
get_footer();
