<?php
/**
 * @var \BM\WooReviewCenter\Reviews\ReviewRepository $repository
 * @var \BM\WooReviewCenter\Admin\Notices            $notices
 * @var \WC_Product|null                             $product
 * @var \WC_Product[]                                $productOptions
 * @var int                                          $productId
 * @var array                                        $reviews
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap wrc-wrap">
    <h1><?php esc_html_e('Review Manager', 'woo-review-center'); ?></h1>

    <p class="description">
        <?php esc_html_e('Pick a product to add reviews manually, import them from JSON, or manage existing ones.', 'woo-review-center'); ?>
    </p>

    <?php include WRC_DIR . 'views/partials/product-picker.php'; ?>

    <?php if ($product instanceof \WC_Product) : ?>
        <hr>
        <h2>
            <?php
            printf(
                /* translators: %s: product name */
                esc_html__('Managing reviews for: %s', 'woo-review-center'),
                '<em>' . esc_html($product->get_name()) . '</em>'
            );
            ?>
            <a href="<?php echo esc_url(get_permalink($productId)); ?>" target="_blank" class="page-title-action">
                <?php esc_html_e('View product', 'woo-review-center'); ?>
            </a>
        </h2>

        <div class="wrc-columns">
            <div class="wrc-col wrc-col-form">
                <?php include WRC_DIR . 'views/partials/add-form.php'; ?>
                <?php include WRC_DIR . 'views/partials/json-import.php'; ?>
            </div>
            <div class="wrc-col wrc-col-table">
                <?php include WRC_DIR . 'views/partials/reviews-table.php'; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
