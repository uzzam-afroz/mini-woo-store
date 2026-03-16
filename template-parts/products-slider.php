<?php
/**
 * Products slider template part
 *
 * @package WooSingle
 */

if (!class_exists("WooCommerce")) {
    return;
}

$products = new WP_Query([
    "post_type" => "product",
    "posts_per_page" => 10,
    "post_status" => "publish",
]);
?>

<section class="products" id="products">
    <div class="container">
        <div class="products__header">
            <span class="products__label"><?php esc_html_e("Our Products", "woosingle"); ?></span>
            <h2 class="products__title"><?php esc_html_e("Featured Products", "woosingle"); ?></h2>
            <p class="products__subtitle"><?php esc_html_e("Browse our curated collection of premium products.", "woosingle"); ?></p>
        </div>

        <div class="products__slider">
            <button class="products__nav products__nav--prev" aria-label="<?php esc_attr_e("Previous products", "woosingle"); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>

            <div class="products__track" id="products-track">
                <?php if ($products->have_posts()): ?>
                    <?php while ($products->have_posts()):
                        $products->the_post(); ?>
                        <?php global $product; ?>
                        <article class="product-card" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                            <div class="product-card__image-wrapper">
                                <?php if ($product->get_image_id()): ?>
                                    <img
                                        src="<?php echo esc_url(wp_get_attachment_image_url($product->get_image_id(), "medium")); ?>"
                                        alt="<?php echo esc_attr($product->get_name()); ?>"
                                        class="product-card__image"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <div class="product-card__image"></div>
                                <?php endif; ?>

                                <?php if ($product->is_on_sale()): ?>
                                    <span class="product-card__badge"><?php esc_html_e("Sale", "woosingle"); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="product-card__content">
                                <?php
                                $product_cats = get_the_terms($product->get_id(), "product_cat");
                                if ($product_cats && !is_wp_error($product_cats)):
                                    $category = reset($product_cats); ?>
                                    <span class="product-card__category"><?php echo esc_html($category->name); ?></span>
                                <?php
                                endif;
                                ?>

                                <h3 class="product-card__title">
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php echo esc_html($product->get_name()); ?>
                                    </a>
                                </h3>
                                <div class="product-card__price">
                                    <?php echo wp_kses_post($product->get_price_html()); ?>
                                </div>
                                <button
                                    class="product-card__btn js-product-quick-view"
                                    data-product-id="<?php echo esc_attr($product->get_id()); ?>"
                                    aria-label="<?php esc_attr_e("View Product", "woosingle"); ?>"
                                >
                                    <?php esc_html_e("View Product", "woosingle"); ?>
                                </button>
                            </div>
                        </article>
                    <?php
                    endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else: ?>
                    <p><?php esc_html_e("No products found.", "woosingle"); ?></p>
                <?php endif; ?>
            </div>

            <button class="products__nav products__nav--next" aria-label="<?php esc_attr_e("Next products", "woosingle"); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    </div>
</section>
