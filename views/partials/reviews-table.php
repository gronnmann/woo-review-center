<?php
/**
 * @var int   $productId
 * @var array $reviews
 */
if (!defined('ABSPATH')) {
    exit;
}

$dateFormat = get_option('date_format') . ' ' . get_option('time_format');
?>
<div class="wrc-card wrc-card-table">
    <h2>
        <?php
        printf(
            /* translators: %d: review count */
            esc_html(_n('%d review', '%d reviews', count($reviews), 'woo-review-center')),
            count($reviews)
        );
        ?>
    </h2>

    <?php if (!$reviews) : ?>
        <p><em><?php esc_html_e('No reviews yet for this product.', 'woo-review-center'); ?></em></p>
    <?php else : ?>
        <table class="wp-list-table widefat striped wrc-reviews-table">
            <thead>
                <tr>
                    <th><?php esc_html_e('Author', 'woo-review-center'); ?></th>
                    <th><?php esc_html_e('Rating', 'woo-review-center'); ?></th>
                    <th><?php esc_html_e('Content', 'woo-review-center'); ?></th>
                    <th><?php esc_html_e('Date', 'woo-review-center'); ?></th>
                    <th><?php esc_html_e('Approved', 'woo-review-center'); ?></th>
                    <th><?php esc_html_e('Verified', 'woo-review-center'); ?></th>
                    <th><?php esc_html_e('Actions', 'woo-review-center'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $review) :
                    $commentId = (int)$review->comment_ID;
                    $rating = (int)$review->rating;
                    $approved = (int)$review->comment_approved === 1;
                    $editLocal = mysql2date('Y-m-d\TH:i', $review->comment_date, false);
                ?>
                    <tr data-comment-id="<?php echo esc_attr((string)$commentId); ?>" class="wrc-row">
                        <td>
                            <strong><?php echo esc_html($review->comment_author); ?></strong>
                            <?php if ($review->comment_author_email) : ?>
                                <br><small><?php echo esc_html($review->comment_author_email); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="wrc-stars" aria-label="<?php echo esc_attr(sprintf(__('%d out of 5', 'woo-review-center'), $rating)); ?>">
                                <?php echo esc_html(str_repeat('★', $rating) . str_repeat('☆', 5 - $rating)); ?>
                            </span>
                        </td>
                        <td class="wrc-content-cell">
                            <?php echo wp_kses_post(wp_trim_words($review->comment_content, 30)); ?>
                        </td>
                        <td><?php echo esc_html(mysql2date($dateFormat, $review->comment_date)); ?></td>
                        <td><?php echo $approved ? '✓' : '—'; ?></td>
                        <td><?php echo $review->verified ? '✓' : '—'; ?></td>
                        <td>
                            <button type="button" class="button button-small wrc-edit-toggle"><?php esc_html_e('Edit', 'woo-review-center'); ?></button>
                            <button type="button" class="button button-small button-link-delete wrc-delete"><?php esc_html_e('Delete', 'woo-review-center'); ?></button>
                        </td>
                    </tr>
                    <tr class="wrc-edit-row" hidden>
                        <td colspan="7">
                            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="wrc-form">
                                <input type="hidden" name="action" value="wrc_update_review">
                                <input type="hidden" name="comment_id" value="<?php echo esc_attr((string)$commentId); ?>">
                                <input type="hidden" name="product_id" value="<?php echo esc_attr((string)$productId); ?>">
                                <?php \BM\WooReviewCenter\Support\Nonce::field(\BM\WooReviewCenter\Support\Nonce::UPDATE); ?>

                                <div class="wrc-edit-grid">
                                    <p>
                                        <label><?php esc_html_e('Reviewer name', 'woo-review-center'); ?>
                                            <input type="text" name="reviewer_name" value="<?php echo esc_attr($review->comment_author); ?>" class="regular-text" required>
                                        </label>
                                    </p>
                                    <p>
                                        <label><?php esc_html_e('Email', 'woo-review-center'); ?>
                                            <input type="email" name="email" value="<?php echo esc_attr($review->comment_author_email); ?>" class="regular-text">
                                        </label>
                                    </p>
                                    <p>
                                        <label><?php esc_html_e('Rating', 'woo-review-center'); ?>
                                            <select name="rating" required>
                                                <?php for ($i = 5; $i >= 1; $i--) : ?>
                                                    <option value="<?php echo esc_attr((string)$i); ?>" <?php selected($i, $rating); ?>>
                                                        <?php echo esc_html(str_repeat('★', $i) . str_repeat('☆', 5 - $i)); ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                        </label>
                                    </p>
                                    <p>
                                        <label><?php esc_html_e('Date', 'woo-review-center'); ?>
                                            <input type="datetime-local" name="date" value="<?php echo esc_attr($editLocal); ?>">
                                        </label>
                                    </p>
                                </div>

                                <p>
                                    <label><?php esc_html_e('Content', 'woo-review-center'); ?>
                                        <textarea name="content" rows="4" class="large-text" required><?php echo esc_textarea($review->comment_content); ?></textarea>
                                    </label>
                                </p>

                                <p>
                                    <label><input type="checkbox" name="approved" value="1" <?php checked($approved); ?>> <?php esc_html_e('Approved', 'woo-review-center'); ?></label>
                                    &nbsp;&nbsp;
                                    <label><input type="checkbox" name="verified" value="1" <?php checked($review->verified); ?>> <?php esc_html_e('Verified owner', 'woo-review-center'); ?></label>
                                </p>

                                <p>
                                    <button type="submit" class="button button-primary"><?php esc_html_e('Save changes', 'woo-review-center'); ?></button>
                                    <button type="button" class="button wrc-edit-cancel"><?php esc_html_e('Cancel', 'woo-review-center'); ?></button>
                                </p>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
