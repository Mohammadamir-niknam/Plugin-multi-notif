<?php
/**
 * Plugin Name: Multi-Notif
 * Description: Multi provider notifications plugin.
 * Version: 1.0.0
 * Author: Multi-Notif
 * Text Domain: multi-notif
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) exit;

define('MULTI_NOTIF_PATH', plugin_dir_path(__FILE__));
define('MULTI_NOTIF_URL', plugin_dir_url(__FILE__));
define('MULTI_NOTIF_VERSION', '1.0.0');

/**
 * Load translations on init (fixes _load_textdomain_just_in_time warning).
 */
function multi_notif_load_textdomain() {
    load_plugin_textdomain('multi-notif', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('init', 'multi_notif_load_textdomain');

/**
 * Simple PSR-4 autoloader for MultiNotif\
 */
spl_autoload_register(function ($class) {
    $prefix = 'MultiNotif\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix)); // e.g. Messaging\Contracts\ProviderInterface
    $relativePath = str_replace('\\', '/', $relative) . '.php';
    $file = MULTI_NOTIF_PATH . 'src/' . $relativePath;

    if (is_readable($file)) {
        require_once $file;
    }
});

/**
 * Hard fallback for ProviderInterface (hosting/autoload edge-cases)
 */
$providerInterfaceFile = MULTI_NOTIF_PATH . 'src/Messaging/Contracts/ProviderInterface.php';
if (
    !interface_exists(\MultiNotif\Messaging\Contracts\ProviderInterface::class, false)
    && is_readable($providerInterfaceFile)
) {
    require_once $providerInterfaceFile;
}

/**
 * Boot plugin
 */
add_action('plugins_loaded', function () {
    if (class_exists(\MultiNotif\Core\Plugin::class)) {
        (new \MultiNotif\Core\Plugin())->boot();
    } else {
        error_log('[Multi-Notif] Core Plugin class not found.');
    }
});
