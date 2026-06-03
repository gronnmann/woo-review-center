<?php
/**
 * @var int $productId
 */
if (!defined('ABSPATH')) {
    exit;
}
$nowLocal = current_time('Y-m-d\TH:i');
?>
<div class="wrc-card">
    <h2><?php esc_html_e('Add a review', 'woo-review-center'); ?></h2>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="wrc-form">
        <input type="hidden" name="action" value="wrc_add_review">
        <input type="hidden" name="product_id" value="<?php echo esc_attr((string)$productId); ?>">
        <?php \BM\WooReviewCenter\Support\Nonce::field(\BM\WooReviewCenter\Support\Nonce::ADD); ?>

        <p>
            <label for="wrc-add-name"><strong><?php esc_html_e('Reviewer name', 'woo-review-center'); ?> <span class="required">*</span></strong></label>
            <input type="text" id="wrc-add-name" name="reviewer_name" class="regular-text" required>
        </p>

        <p>
            <label for="wrc-add-email"><strong><?php esc_html_e('Email (optional)', 'woo-review-center'); ?></strong></label>
            <input type="email" id="wrc-add-email" name="email" class="regular-text">
        </p>

        <p>
            <label for="wrc-add-content"><strong><?php esc_html_e('Review content', 'woo-review-center'); ?> <span class="required">*</span></strong></label>
            <textarea id="wrc-add-content" name="content" rows="5" class="large-text" required></textarea>
        </p>

        <p>
            <label for="wrc-add-rating"><strong><?php esc_html_e('Rating', 'woo-review-center'); ?> <span class="required">*</span></strong></label>
            <select id="wrc-add-rating" name="rating" required>
                <?php for ($i = 5; $i >= 1; $i--) : ?>
                    <option value="<?php echo esc_attr((string)$i); ?>" <?php selected($i, 5); ?>>
                        <?php echo esc_html(str_repeat('★', $i) . str_repeat('☆', 5 - $i) . ' (' . $i . ')'); ?>
                    </option>
                <?php endfor; ?>
            </select>
        </p>

        <p>
            <label for="wrc-add-date"><strong><?php esc_html_e('Date', 'woo-review-center'); ?></strong></label>
            <input type="datetime-local" id="wrc-add-date" name="date" value="<?php echo esc_attr($nowLocal); ?>">
        </p>

        <p>
            <label><input type="checkbox" name="approved" value="1" checked> <?php esc_html_e('Approved', 'woo-review-center'); ?></label>
            &nbsp;&nbsp;
            <label><input type="checkbox" name="verified" value="1" checked> <?php esc_html_e('Verified owner', 'woo-review-center'); ?></label>
        </p>

        <p>
            <button type="submit" class="button button-primary"><?php esc_html_e('Add review', 'woo-review-center'); ?></button>
        </p>
    </form>
</div>
