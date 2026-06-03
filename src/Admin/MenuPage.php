<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Admin;

use BM\WooReviewCenter\Reviews\JsonImporter;
use BM\WooReviewCenter\Reviews\ReviewInput;
use BM\WooReviewCenter\Reviews\ReviewRepository;
use BM\WooReviewCenter\Reviews\ReviewValidator;
use BM\WooReviewCenter\Support\Nonce;
use Throwable;

final class MenuPage
{
    public const SLUG       = 'wrc-review-manager';
    public const CAPABILITY = 'moderate_comments';

    private ReviewRepository $repository;
    private ReviewValidator $validator;
    private JsonImporter $importer;
    private Notices $notices;

    public function __construct(
        ReviewRepository $repository,
        ReviewValidator $validator,
        JsonImporter $importer,
        Notices $notices
    ) {
        $this->repository = $repository;
        $this->validator = $validator;
        $this->importer = $importer;
        $this->notices = $notices;
    }

    public function register(): void
    {
        add_submenu_page(
            'edit.php?post_type=product',
            __('Review Manager', 'woo-review-center'),
            __('Review Manager', 'woo-review-center'),
            self::CAPABILITY,
            self::SLUG,
            [$this, 'render']
        );
    }

    public function render(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            wp_die(esc_html__('You do not have permission to access this page.', 'woo-review-center'));
        }

        $productId = isset($_GET['product_id']) ? absint($_GET['product_id']) : 0;
        $product = $productId > 0 ? wc_get_product($productId) : null;
        $productOptions = $this->listProductOptions($productId);
        $reviews = $product ? $this->repository->listForProduct($productId) : [];

        $repository = $this->repository;
        $notices = $this->notices;

        include WRC_DIR . 'views/page.php';
    }

    public function handleAdd(): void
    {
        $this->guard(Nonce::ADD);

        $productId = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $input = ReviewInput::fromArray($this->postArray(), $productId);
        $errors = $this->validator->validate($input);

        if ($errors) {
            $this->notices->errors($errors);
            $this->redirectBack($productId);
        }

        try {
            $this->repository->create($input);
            $this->notices->success(__('Review added.', 'woo-review-center'));
        } catch (Throwable $e) {
            $this->notices->error($e->getMessage());
        }

        $this->redirectBack($input->productId);
    }

    public function handleUpdate(): void
    {
        $this->guard(Nonce::UPDATE);

        $commentId = isset($_POST['comment_id']) ? absint($_POST['comment_id']) : 0;
        $productId = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;

        if ($commentId <= 0) {
            $this->notices->error(__('Missing review id.', 'woo-review-center'));
            $this->redirectBack($productId);
        }

        $input = ReviewInput::fromArray($this->postArray(), $productId);
        $errors = $this->validator->validate($input);

        if ($errors) {
            $this->notices->errors($errors);
            $this->redirectBack($productId);
        }

        try {
            $this->repository->update($commentId, $input);
            $this->notices->success(__('Review updated.', 'woo-review-center'));
        } catch (Throwable $e) {
            $this->notices->error($e->getMessage());
        }

        $this->redirectBack($input->productId);
    }

    public function handleImport(): void
    {
        $this->guard(Nonce::IMPORT);

        $productId = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $rawJson = isset($_POST['json']) ? wp_unslash((string)$_POST['json']) : '';

        $result = $this->importer->import($rawJson, $productId > 0 ? $productId : null);

        $this->notices->success(sprintf(
            /* translators: 1: imported count, 2: failed count */
            __('Imported %1$d review(s). Failed: %2$d.', 'woo-review-center'),
            $result->created,
            $result->failed()
        ));

        foreach ($result->errors as $err) {
            $this->notices->error(sprintf(
                /* translators: 1: row index, 2: error messages */
                __('Row %1$d: %2$s', 'woo-review-center'),
                (int)$err['index'] + 1,
                implode('; ', $err['messages'])
            ));
        }

        $this->redirectBack($productId);
    }

    public function ajaxDelete(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            wp_send_json_error(['message' => __('Forbidden.', 'woo-review-center')], 403);
        }
        check_ajax_referer(Nonce::DELETE, 'nonce');

        $commentId = isset($_POST['comment_id']) ? absint($_POST['comment_id']) : 0;
        if ($commentId <= 0) {
            wp_send_json_error(['message' => __('Missing review id.', 'woo-review-center')], 400);
        }

        try {
            $this->repository->delete($commentId);
            wp_send_json_success(['comment_id' => $commentId]);
        } catch (Throwable $e) {
            wp_send_json_error(['message' => $e->getMessage()], 400);
        }
    }

    private function guard(string $action): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            wp_die(esc_html__('You do not have permission to perform this action.', 'woo-review-center'));
        }
        Nonce::verifyAdmin($action);
    }

    private function postArray(): array
    {
        return array_map(static function ($value) {
            if (is_string($value)) {
                return wp_unslash($value);
            }
            return $value;
        }, $_POST);
    }

    /**
     * @return \WC_Product[]
     */
    private function listProductOptions(int $selectedProductId): array
    {
        $ids = get_posts([
            'post_type'      => 'product',
            'post_status'    => ['publish', 'private', 'draft', 'pending'],
            'posts_per_page' => 50,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ]);

        $ids = array_map('intval', $ids);
        if ($selectedProductId > 0 && !in_array($selectedProductId, $ids, true)) {
            array_unshift($ids, $selectedProductId);
        }

        $products = [];
        foreach ($ids as $id) {
            $product = wc_get_product($id);
            if ($product instanceof \WC_Product) {
                $products[] = $product;
            }
        }

        return $products;
    }

    private function redirectBack(int $productId): void
    {
        $url = admin_url('edit.php?post_type=product&page=' . self::SLUG);
        if ($productId > 0) {
            $url = add_query_arg('product_id', $productId, $url);
        }
        wp_safe_redirect($url);
        exit;
    }
}
