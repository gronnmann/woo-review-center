<?php
/**
 * @var int              $productId
 * @var \WC_Product|null $product
 * @var \WC_Product[]    $productOptions
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<form method="get" class="wrc-product-picker">
    <input type="hidden" name="post_type" value="product">
    <input type="hidden" name="page" value="<?php echo esc_attr(\BM\WooReviewCenter\Admin\MenuPage::SLUG); ?>">

    <label for="wrc-product-search">
        <strong><?php esc_html_e('Product', 'woo-review-center'); ?></strong>
    </label>

    <select
        id="wrc-product-search"
        class="wrc-product-search"
        name="product_id"
        data-placeholder="<?php esc_attr_e('Search for a product…', 'woo-review-center'); ?>"
        style="width: 360px;"
    >
        <option value=""></option>
        <?php foreach ($productOptions as $productOption) : ?>
            <?php $optionId = $productOption->get_id(); ?>
            <option
                value="<?php echo esc_attr((string)$optionId); ?>"
                <?php selected($optionId, $productId); ?>
            >
                <?php echo esc_html(sprintf('#%d — %s', $optionId, $productOption->get_name())); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="button button-primary"><?php esc_html_e('Load', 'woo-review-center'); ?></button>
</form>
