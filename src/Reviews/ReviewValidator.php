<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Reviews;

final class ReviewValidator
{
    public function validate(ReviewInput $input): array
    {
        $errors = [];

        if ($input->productId <= 0) {
            $errors[] = __('Product is required.', 'woo-review-center');
        } else {
            $post = get_post($input->productId);
            if (!$post || $post->post_type !== 'product') {
                $errors[] = sprintf(
                    /* translators: %d: product ID */
                    __('Product #%d does not exist.', 'woo-review-center'),
                    $input->productId
                );
            }
        }

        if ($input->reviewerName === '') {
            $errors[] = __('Reviewer name is required.', 'woo-review-center');
        }

        if (trim(wp_strip_all_tags($input->content)) === '') {
            $errors[] = __('Review content is required.', 'woo-review-center');
        }

        if ($input->rating < 1 || $input->rating > 5) {
            $errors[] = __('Rating must be between 1 and 5.', 'woo-review-center');
        }

        if ($input->email !== '' && !is_email($input->email)) {
            $errors[] = __('Email address is not valid.', 'woo-review-center');
        }

        return $errors;
    }
}
