<?php
namespace MultiNotif\Admin;

if (!defined('ABSPATH')) exit;

class AdminMenu
{
    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenus']);
        add_action('admin_init', [$this, 'registerSettings']);
    }

    public function addMenus(): void
    {
        add_menu_page(
            __('مولتی نوتیف', 'multi-notif'),
            __('مولتی نوتیف', 'multi-notif'),
            'manage_options',
            'multi-notif',
            [$this, 'renderDashboard'],
            'dashicons-megaphone',
            56
        );

        add_submenu_page(
            'multi-notif',
            __('داشبورد', 'multi-notif'),
            __('داشبورد', 'multi-notif'),
            'manage_options',
            'multi-notif',
            [$this, 'renderDashboard']
        );

        add_submenu_page(
            'multi-notif',
            __('تنظیمات ارائه‌دهنده‌ها', 'multi-notif'),
            __('Provider Settings', 'multi-notif'),
            'manage_options',
            'multi-notif-provider-settings',
            [$this, 'renderProviderSettings']
        );

        add_submenu_page(
            'multi-notif',
            __('تست اتصال', 'multi-notif'),
            __('Connection Test', 'multi-notif'),
            'manage_options',
            'multi-notif-connection-test',
            [$this, 'renderConnectionTest']
        );

        // IMPORTANT:
        // If you previously had:
        // add_submenu_page(..., 'content-publisher', [new ContentPublisherSettingsPage(), ...])
        // remove it until that class exists.
    }

    public function registerSettings(): void
    {
        // Telegram
        register_setting('multi_notif_provider_settings', 'multi_notif_telegram_token', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ]);

        register_setting('multi_notif_provider_settings', 'multi_notif_telegram_chat_id', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ]);

        // Bale
        register_setting('multi_notif_provider_settings', 'multi_notif_bale_token', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ]);

        register_setting('multi_notif_provider_settings', 'multi_notif_bale_chat_id', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ]);

        // Rubika
        register_setting('multi_notif_provider_settings', 'multi_notif_rubika_api_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ]);

        register_setting('multi_notif_provider_settings', 'multi_notif_rubika_chat_id', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ]);
    }

    public function renderDashboard(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('داشبورد مولتی نوتیف', 'multi-notif') . '</h1>';
        echo '<p>' . esc_html__('افزونه با موفقیت بارگذاری شد.', 'multi-notif') . '</p>';
        echo '</div>';
    }

    public function renderProviderSettings(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $file = MULTI_NOTIF_PATH . 'src/Admin/Views/provider-settings.php';
        if (is_readable($file)) {
            include $file;
            return;
        }

        echo '<div class="wrap"><h1>Provider Settings</h1><p>View file not found: src/Admin/Views/provider-settings.php</p></div>';
    }

    public function renderConnectionTest(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $file = MULTI_NOTIF_PATH . 'src/Admin/Views/connection-test.php';
        if (is_readable($file)) {
            include $file;
            return;
        }

        echo '<div class="wrap"><h1>Connection Test</h1><p>View file not found: src/Admin/Views/connection-test.php</p></div>';
    }
}
