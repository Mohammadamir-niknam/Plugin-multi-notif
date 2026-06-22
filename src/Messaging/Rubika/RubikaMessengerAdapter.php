<?php
namespace MultiNotif\Messaging\Rubika;

use MultiNotif\Messaging\Contracts\ProviderInterface;

if (!defined('ABSPATH')) exit;

class RubikaMessengerAdapter implements ProviderInterface
{
    private string $apiKey;
    private string $lastError = '';

    public function __construct(string $apiKey)
    {
        $this->apiKey = trim($apiKey);
    }

    public function checkToken(): bool
    {
        $this->lastError = '';

        if ($this->apiKey === '') {
            $this->lastError = 'Rubika api_key is empty.';
            return false;
        }

        // If you have a real "check auth" endpoint, call it here.
        // For now: config presence check only.
        return true;
    }

    public function send(string $chatId, string $message): bool
    {
        $this->lastError = '';

        $chatId  = trim($chatId);
        $message = trim($message);

        if ($this->apiKey === '') {
            $this->lastError = 'Rubika api_key is empty.';
            return false;
        }

        if ($chatId === '') {
            $this->lastError = 'Rubika chat_id is empty.';
            return false;
        }

        if ($message === '') {
            $this->lastError = 'Message is empty.';
            return false;
        }

        // TODO: Replace with real Rubika endpoint/signature.
        $this->lastError = 'Rubika send is not implemented with real endpoint yet.';
        return false;
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}
