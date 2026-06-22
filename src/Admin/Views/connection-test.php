<?php
if (!defined('ABSPATH')) exit;

/** @var string $activeProvider */
/** @var array $settings */

$activeProvider = isset($activeProvider) ? (string) $activeProvider : 'bale';
$settings       = isset($settings) && is_array($settings) ? $settings : [];

$nonceCheck = wp_create_nonce('multi_notif_check_token');
$nonceSend  = wp_create_nonce('multi_notif_send_test');
?>
<div class="wrap multi-notif-admin">
    <h1>تست اتصال</h1>
    <p class="description">ابتدا صحت توکن را بررسی کنید، سپس یک پیام آزمایشی ارسال کنید.</p>

    <div class="card" style="max-width:900px;padding:16px;">
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row">ارائه‌دهنده فعال</th>
                <td><strong><?php echo esc_html(strtoupper($activeProvider)); ?></strong></td>
            </tr>

            <tr>
                <th scope="row"><label for="mn_test_chat_id">چت‌آی‌دی مقصد تست</label></th>
                <td>
                    <input type="text" id="mn_test_chat_id" class="regular-text"
                           value="<?php echo esc_attr($settings['default_chat_id'] ?? ''); ?>"
                           placeholder="مثال: 1000xxxx یا @channel_username" dir="ltr" />
                    <p class="description">اگر خالی بگذارید، از چت‌آی‌دی پیش‌فرض تنظیمات استفاده می‌شود.</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="mn_test_message">متن پیام تست</label></th>
                <td>
                    <textarea id="mn_test_message" rows="4" class="large-text">تست اتصال افزونه مولتی نوتیف ✅</textarea>
                </td>
            </tr>
        </table>

        <p style="margin-top:16px;">
            <button class="button" id="mn_check_token">بررسی توکن</button>
            <button class="button button-primary" id="mn_send_test">ارسال پیام تست</button>
        </p>

        <div id="mn_test_result" style="margin-top:12px;font-weight:600;"></div>
        <pre id="mn_test_debug" style="margin-top:10px;background:#f6f7f7;padding:10px;display:none;max-height:260px;overflow:auto;"></pre>
    </div>
</div>

<script>
(function($){
    const ajaxUrl = window.ajaxurl || '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';

    function showResult(ok, text, debugObj) {
        const $res = $('#mn_test_result');
        const $dbg = $('#mn_test_debug');

        $res.css('color', ok ? '#1d7f1d' : '#b32d2e').text((ok ? '✅ ' : '❌ ') + text);

        if (debugObj) {
            $dbg.text(typeof debugObj === 'string' ? debugObj : JSON.stringify(debugObj, null, 2)).show();
        } else {
            $dbg.hide().text('');
        }
    }

    $('#mn_check_token').on('click', function(){
        const $btn = $(this);
        $btn.prop('disabled', true).text('در حال بررسی...');

        $.post(ajaxUrl, {
            action: 'multi_notif_check_token',
            _wpnonce: '<?php echo esc_js($nonceCheck); ?>'
        })
        .done(function(resp){
            if (resp && resp.success) {
                showResult(true, (resp.data && resp.data.message) ? resp.data.message : 'توکن معتبر است.', resp.data || null);
            } else {
                const msg = (resp && resp.data && resp.data.message) ? resp.data.message : 'توکن نامعتبر است یا بررسی انجام نشد.';
                showResult(false, msg, resp || null);
            }
        })
        .fail(function(xhr){
            showResult(false, 'خطای ارتباط با سرور هنگام بررسی توکن. کد: ' + (xhr.status || 'نامشخص'));
        })
        .always(function(){
            $btn.prop('disabled', false).text('بررسی توکن');
        });
    });

    $('#mn_send_test').on('click', function(){
        const $btn = $(this);
        $btn.prop('disabled', true).text('در حال ارسال...');

        $.post(ajaxUrl, {
            action: 'multi_notif_send_test',
            _wpnonce: '<?php echo esc_js($nonceSend); ?>',
            chat_id: $('#mn_test_chat_id').val(),
            message: $('#mn_test_message').val()
        })
        .done(function(resp){
            if (resp && resp.success) {
                showResult(true, (resp.data && resp.data.message) ? resp.data.message : 'پیام تست با موفقیت ارسال شد.', resp.data || null);
            } else {
                const msg = (resp && resp.data && resp.data.message) ? resp.data.message : 'ارسال پیام تست ناموفق بود.';
                showResult(false, msg, resp || null);
            }
        })
        .fail(function(xhr){
            showResult(false, 'خطای ارتباط با سرور هنگام ارسال پیام تست. کد: ' + (xhr.status || 'نامشخص'));
        })
        .always(function(){
            $btn.prop('disabled', false).text('ارسال پیام تست');
        });
    });
})(jQuery);
</script>
