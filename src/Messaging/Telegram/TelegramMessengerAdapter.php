<?php
namespace MultiNotif\Messaging\Telegram;

use MultiNotif\Messaging\Contracts\ProviderInterface;

if (!defined('ABSPATH')) exit;

class TelegramMessengerAdapter implements ProviderInterface
{
    private string $token;
    private string $lastError = '';

    public function __construct(string $token)
    {
        $this->token = trim($token);
    }

    public function checkToken(): bool
    {
        $this->lastError = '';

        if ($this->token === '') {
            $this->lastError = 'Telegram token is empty.';
            return false;
        }

        $url = 'https://api.telegram.org/bot' . rawurlencode($this->token) . '/getMe';

        $res = wp_remote_get($url, [
            'timeout' => 15,
        ]);

        if (is_wp_error($res)) {
            $this->lastError = $res->get_error_message();
            return false;
        }

        $code = (int) wp_remote_retrieve_response_code($res);
        $body = wp_remote_retrieve_body($res);
        $json = json_decode($body, true);

        if ($code !== 200 || !is_array($json) || empty($json['ok'])) {
            $this->lastError = 'Telegram token check failed.';
            return false;
        }

        return true;
    }

    public function send(string $chatId, string $message): bool
    {
        $this->lastError = '';

        $chatId  = trim($chatId);
        $message = trim($message);

        if ($this->token === '') {
            $this->lastError = 'Telegram token is empty.';
            return false;
        }

        if ($chatId === '') {
            $this->lastError = 'Telegram chat_id is empty.';
            return false;
        }

        if ($message === '') {
            $this->lastError = 'Message is empty.';
            return false;
        }

        $url = 'https://api.telegram.org/bot' . rawurlencode($this->token) . '/sendMessage';

        $res = wp_remote_post($url, [
            'timeout' => 20,
            'body'    => [
                'chat_id' => $chatId,
                'text'    => $message,
            ],
        ]);

        if (is_wp_error($res)) {
            $this->lastError = $res->get_error_message();
            return false;
        }

        $code = (int) wp_remote_retrieve_response_code($res);
        $body = wp_remote_retrieve_body($res);
        $json = json_decode($body, true);

        if ($code !== 200 || !is_array($json) || empty($json['ok'])) {
            $this->lastError = 'Telegram send failed.';
            return false;
        }

        return true;
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}
