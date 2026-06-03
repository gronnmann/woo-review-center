<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Reviews;

use RuntimeException;

final class ReviewRepository
{
    public function create(ReviewInput $input): int
    {
        $commentId = wp_insert_comment([
            'comment_post_ID'      => $input->productId,
            'comment_author'       => $input->reviewerName,
            'comment_author_email' => $input->email,
            'comment_content'      => $input->content,
            'comment_type'         => 'review',
            'comment_approved'     => $input->approved ? 1 : 0,
            'comment_date_gmt'     => $input->dateGmt,
            'comment_date'         => get_date_from_gmt($input->dateGmt),
        ]);

        if (!$commentId) {
            throw new RuntimeException(__('Failed to create review.', 'woo-review-center'));
        }

        update_comment_meta((int)$commentId, 'rating', $input->rating);
        update_comment_meta((int)$commentId, 'verified', $input->verified ? 1 : 0);

        $this->clearProductTransients($input->productId);

        return (int)$commentId;
    }

    public function update(int $commentId, ReviewInput $input): void
    {
        $existing = get_comment($commentId);
        if (!$existing || $existing->comment_type !== 'review') {
            throw new RuntimeException(__('Review not found.', 'woo-review-center'));
        }

        $ok = wp_update_comment([
            'comment_ID'           => $commentId,
            'comment_post_ID'      => $input->productId,
            'comment_author'       => $input->reviewerName,
            'comment_author_email' => $input->email,
            'comment_content'      => $input->content,
            'comment_approved'     => $input->approved ? 1 : 0,
            'comment_date_gmt'     => $input->dateGmt,
            'comment_date'         => get_date_from_gmt($input->dateGmt),
        ]);

        if ($ok === false) {
            throw new RuntimeException(__('Failed to update review.', 'woo-review-center'));
        }

        update_comment_meta($commentId, 'rating', $input->rating);
        update_comment_meta($commentId, 'verified', $input->verified ? 1 : 0);

        $this->clearProductTransients((int)$existing->comment_post_ID);
        if ((int)$existing->comment_post_ID !== $input->productId) {
            $this->clearProductTransients($input->productId);
        }
    }

    public function delete(int $commentId): void
    {
        $existing = get_comment($commentId);
        if (!$existing || $existing->comment_type !== 'review') {
            throw new RuntimeException(__('Review not found.', 'woo-review-center'));
        }

        $productId = (int)$existing->comment_post_ID;

        if (!wp_delete_comment($commentId, true)) {
            throw new RuntimeException(__('Failed to delete review.', 'woo-review-center'));
        }

        $this->clearProductTransients($productId);
    }

    public function get(int $commentId): ?object
    {
        $comment = get_comment($commentId);
        if (!$comment || $comment->comment_type !== 'review') {
            return null;
        }
        $comment->rating = (int)get_comment_meta($commentId, 'rating', true);
        $comment->verified = (int)get_comment_meta($commentId, 'verified', true) === 1;
        return $comment;
    }

    public function listForProduct(int $productId): array
    {
        $comments = get_comments([
            'post_id' => $productId,
            'type'    => 'review',
            'status'  => 'all',
            'orderby' => 'comment_date_gmt',
            'order'   => 'DESC',
        ]);

        foreach ($comments as $c) {
            $c->rating = (int)get_comment_meta((int)$c->comment_ID, 'rating', true);
            $c->verified = (int)get_comment_meta((int)$c->comment_ID, 'verified', true) === 1;
        }

        return $comments;
    }

    public function clearProductTransients(int $productId): void
    {
        if (class_exists(\WC_Comments::class)) {
            \WC_Comments::clear_transients($productId);
        }
    }
}
