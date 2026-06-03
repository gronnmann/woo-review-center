<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Support;

final class Nonce
{
    public const ADD    = 'wrc_add_review';
    public const UPDATE = 'wrc_update_review';
    public const IMPORT = 'wrc_import_json';
    public const DELETE = 'wrc_delete_review';

    public static function field(string $action): void
    {
        wp_nonce_field($action, $action . '_nonce');
    }

    public static function verifyAdmin(string $action): void
    {
        check_admin_referer($action, $action . '_nonce');
    }

    public static function create(string $action): string
    {
        return wp_create_nonce($action);
    }
}
