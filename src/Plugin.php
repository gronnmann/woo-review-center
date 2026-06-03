<?php

declare(strict_types=1);

namespace BM\WooReviewCenter;

use BM\WooReviewCenter\Admin\AssetLoader;
use BM\WooReviewCenter\Admin\MenuPage;
use BM\WooReviewCenter\Admin\Notices;
use BM\WooReviewCenter\Reviews\JsonImporter;
use BM\WooReviewCenter\Reviews\ReviewRepository;
use BM\WooReviewCenter\Reviews\ReviewValidator;

final class Plugin
{
    private MenuPage $menu;
    private AssetLoader $assets;
    private Notices $notices;

    public function __construct()
    {
        $repository = new ReviewRepository();
        $validator = new ReviewValidator();
        $importer = new JsonImporter($repository, $validator);

        $this->notices = new Notices();
        $this->menu = new MenuPage($repository, $validator, $importer, $this->notices);
        $this->assets = new AssetLoader();
    }

    public function boot(): void
    {
        load_plugin_textdomain('woo-review-center', false, dirname(plugin_basename(WRC_FILE)) . '/languages');

        if (!is_admin()) {
            return;
        }

        add_action('admin_menu', [$this->menu, 'register']);
        add_action('admin_enqueue_scripts', [$this->assets, 'maybeEnqueue']);
        add_action('admin_notices', [$this->notices, 'render']);

        add_action('admin_post_wrc_add_review', [$this->menu, 'handleAdd']);
        add_action('admin_post_wrc_update_review', [$this->menu, 'handleUpdate']);
        add_action('admin_post_wrc_import_json', [$this->menu, 'handleImport']);
        add_action('wp_ajax_wrc_delete_review', [$this->menu, 'ajaxDelete']);
    }
}
