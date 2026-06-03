<?php
/**
 * Plugin Name: WooCommerce Review Center
 * Description: Manually manage WooCommerce product reviews — add single reviews or bulk-import from JSON.
 * Version: 0.1.0
 * Author: gronnmann
 * Text Domain: woo-review-center
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('WRC_FILE', __FILE__);
define('WRC_DIR', plugin_dir_path(__FILE__));
define('WRC_URL', plugin_dir_url(__FILE__));
define('WRC_VERSION', '0.1.0');

spl_autoload_register(static function (string $class): void {
    $prefix = 'BM\\WooReviewCenter\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = WRC_DIR . 'src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

add_action('plugins_loaded', static function (): void {
    if (!class_exists(\WooCommerce::class)) {
        add_action('admin_notices', static function (): void {
            printf(
                '<div class="notice notice-error"><p>%s</p></div>',
                esc_html__('WooCommerce Review Center requires WooCommerce to be installed and active.', 'woo-review-center')
            );
        });
        return;
    }

    (new \BM\WooReviewCenter\Plugin())->boot();
}, 10);
