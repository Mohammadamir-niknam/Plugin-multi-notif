<?php
namespace MultiNotif\Messaging\Bale;

use MultiNotif\Messaging\Contracts\ProviderInterface;

if (!defined('ABSPATH')) exit;

class BaleMessengerAdapter implements ProviderInterface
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
            $this->lastError = 'Bale token is empty.';
            return false;
        }

        // Minimal safe validation (you can replace with real Bale endpoint)
        // For now, token existence is required.
        return true;
    }

    public function send(string $chatId, string $message): bool
    {
        $this->lastError = '';

        $chatId  = trim($chatId);
        $message = trim($message);

        if ($this->token === '') {
            $this->lastError = 'Bale token is empty.';
            return false;
        }

        if ($chatId === '') {
            $this->lastError = 'Bale chat_id is empty.';
            return false;
        }

        if ($message === '') {
            $this->lastError = 'Message is empty.';
            return false;
        }

        // TODO: Replace with actual Bale API endpoint/method for your bot.
        // This placeholder is intentionally fail-safe (no fatal).
        // Example:
        // $url = 'https://tapi.bale.ai/bot' . rawurlencode($this->token) . '/sendMessage';

        $this->lastError = 'Bale send is not implemented with real endpoint yet.';
        return false;
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}
