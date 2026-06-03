<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Admin;

use BM\WooReviewCenter\Support\Nonce;

final class AssetLoader
{
    public const PAGE_HOOK = 'product_page_wrc-review-manager';

    public function maybeEnqueue(string $hook): void
    {
        if ($hook !== self::PAGE_HOOK) {
            return;
        }

        wp_enqueue_script('wc-enhanced-select');
        wp_enqueue_style('woocommerce_admin_styles');
        wp_enqueue_style('select2');

        wp_enqueue_style(
            'wrc-admin',
            WRC_URL . 'assets/admin.css',
            [],
            WRC_VERSION
        );

        wp_enqueue_script(
            'wrc-admin',
            WRC_URL . 'assets/admin.js',
            ['jquery', 'wc-enhanced-select'],
            WRC_VERSION,
            true
        );

        wp_localize_script('wrc-admin', 'WRCData', [
            'ajaxUrl'     => admin_url('admin-ajax.php'),
            'deleteNonce' => Nonce::create(Nonce::DELETE),
            'pageUrl'     => admin_url('edit.php?post_type=product&page=wrc-review-manager'),
            'strings'     => [
                'confirmDelete' => __('Delete this review? This cannot be undone.', 'woo-review-center'),
                'parseError'    => __('Invalid JSON: please fix syntax errors before importing.', 'woo-review-center'),
                'deleteFailed'  => __('Could not delete the review.', 'woo-review-center'),
            ],
        ]);
    }
}
