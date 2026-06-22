<?php
namespace MultiNotif\Messaging\Contracts;

if (!defined('ABSPATH')) exit;

interface ProviderInterface
{
    public function checkToken(): bool;
    public function send(string $chatId, string $message): bool;
    public function getLastError(): string;
}
