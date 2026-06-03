<?php
/**
 * @var int $productId
 */
if (!defined('ABSPATH')) {
    exit;
}
$example = <<<JSON
[
  {
    "reviewer_name": "Anna K.",
    "email": "anna@example.com",
    "content": "Great product!",
    "rating": 5,
    "date": "2026-05-20 14:30:00",
    "verified": true,
    "approved": true
  },
  {
    "product_id": 42,
    "name": "Marek",
    "review": "Decent.",
    "rating": 3
  }
]
JSON;
?>
<div class="wrc-card">
    <details>
        <summary><strong><?php esc_html_e('Bulk import from JSON', 'woo-review-center'); ?></strong></summary>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="wrc-form wrc-json-form">
            <input type="hidden" name="action" value="wrc_import_json">
            <input type="hidden" name="product_id" value="<?php echo esc_attr((string)$productId); ?>">
            <?php \BM\WooReviewCenter\Support\Nonce::field(\BM\WooReviewCenter\Support\Nonce::IMPORT); ?>

            <p class="description">
                <?php esc_html_e('Paste a JSON array of review objects. Rows without a product_id will be attached to the product selected above. Accepted aliases: name/author → reviewer_name, review/comment → content, date_gmt/created_at → date.', 'woo-review-center'); ?>
            </p>

            <p>
                <textarea name="json" rows="10" class="large-text code" placeholder="<?php echo esc_attr($example); ?>" required></textarea>
            </p>

            <p class="wrc-inline-error" hidden></p>

            <p>
                <button type="submit" class="button button-primary"><?php esc_html_e('Import reviews', 'woo-review-center'); ?></button>
            </p>
        </form>
    </details>
</div>
