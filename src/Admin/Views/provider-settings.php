<?php
if (!defined('ABSPATH')) exit;

/** @var array $providers */
/** @var string $activeProvider */
/** @var array $settings */

$providers      = isset($providers) && is_array($providers) ? $providers : [];
$activeProvider = isset($activeProvider) ? (string) $activeProvider : 'bale';
$settings       = isset($settings) && is_array($settings) ? $settings : [];

$nonce = wp_create_nonce('multi_notif_provider_settings');
?>
<div class="wrap multi-notif-admin">
    <h1>تنظیمات ارائه‌دهنده</h1>
    <p class="description">در این بخش می‌توانید ارائه‌دهنده پیام‌رسان را انتخاب و اطلاعات اتصال را ذخیره کنید.</p>

    <div class="card" style="max-width:900px;padding:16px;">
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="mn_provider">ارائه‌دهنده فعال</label></th>
                <td>
                    <select id="mn_provider">
                        <?php if (empty($providers)): ?>
                            <option value="bale" <?php selected($activeProvider, 'bale'); ?>>بله (Bale)</option>
                        <?php else: ?>
                            <?php foreach ($providers as $key => $label): ?>
                                <option value="<?php echo esc_attr($key); ?>" <?php selected($activeProvider, $key); ?>>
                                    <?php echo esc_html($label); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <p class="description">پیام‌های تست و ارسال‌ها با این ارائه‌دهنده انجام می‌شود.</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="mn_bot_token">توکن ربات</label></th>
                <td>
                    <input type="text" id="mn_bot_token" class="regular-text"
                           value="<?php echo esc_attr($settings['bot_token'] ?? ''); ?>"
                           placeholder="مثال: 123456:ABCDEF..." dir="ltr" />
                    <p class="description">توکن ربات پیام‌رسان (برای Bale از BotFather مربوطه دریافت کنید).</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="mn_default_chat_id">چت‌آی‌دی پیش‌فرض</label></th>
                <td>
                    <input type="text" id="mn_default_chat_id" class="regular-text"
                           value="<?php echo esc_attr($settings['default_chat_id'] ?? ''); ?>"
                           placeholder="مثال: 1000xxxx یا @channel_username" dir="ltr" />
                    <p class="description">در صورت خالی بودن مقصد در فرم‌ها، این مقدار استفاده می‌شود.</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="mn_enabled">وضعیت افزونه</label></th>
                <td>
                    <label>
                        <input type="checkbox" id="mn_enabled" <?php checked((int)($settings['enabled'] ?? 1), 1); ?> />
                        فعال باشد
                    </label>
                </td>
            </tr>
        </table>

        <p style="margin-top:16px;">
            <button class="button button-primary" id="mn_save_provider_settings">ذخیره تنظیمات</button>
            <span id="mn_save_result" style="margin-right:10px;"></span>
        </p>
    </div>
</div>

<script>
(function($){
    const ajaxUrl = window.ajaxurl || '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';

    $('#mn_save_provider_settings').on('click', function(){
        const $btn = $(this);
        const $res = $('#mn_save_result');
        $res.text('');

        const payload = {
            action: 'multi_notif_save_provider_settings',
            _wpnonce: '<?php echo esc_js($nonce); ?>',
            provider: $('#mn_provider').val(),
            bot_token: $('#mn_bot_token').val(),
            default_chat_id: $('#mn_default_chat_id').val(),
            enabled: $('#mn_enabled').is(':checked') ? 1 : 0
        };

        $btn.prop('disabled', true).text('در حال ذخیره...');
        $.post(ajaxUrl, payload)
            .done(function(resp){
                if (resp && resp.success) {
                    $res.css('color', '#1d7f1d').text('✅ تنظیمات با موفقیت ذخیره شد.');
                } else {
                    const msg = (resp && resp.data && resp.data.message) ? resp.data.message : 'خطا در ذخیره تنظیمات.';
                    $res.css('color', '#b32d2e').text('❌ ' + msg);
                }
            })
            .fail(function(xhr){
                $res.css('color', '#b32d2e').text('❌ خطای ارتباط با سرور: ' + (xhr.status || 'نامشخص'));
            })
            .always(function(){
                $btn.prop('disabled', false).text('ذخیره تنظیمات');
            });
    });
})(jQuery);
</script>
