<?php

namespace MessageLog\Handlers;

class TelegramHandler extends AbstractHandler
{
    public function send(string $level, string $message, array $context = []): bool
    {
        if (!$this->isEnabled() || !$this->shouldHandle($level)) {
            return false;
        }

        $botToken = $this->config['bot_token'] ?? null;
        $chatId = $this->config['chat_id'] ?? null;

        if (!$botToken || !$chatId) {
            return false;
        }

        $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
        $formattedMessage = $this->formatMessage($level, $message, $context);

        $data = [
            'chat_id' => $chatId,
            'text' => $formattedMessage,
            'parse_mode' => 'Markdown',
            'disable_web_page_preview' => true,
        ];

        return $this->sendRequest($url, $data);
    }

    public function formatMessage(string $level, string $message, array $context = []): string
    {
        $timestamp = date('Y-m-d H:i:s');
        $environment = config('app.env', 'unknown');
        $appName = config('app.name', 'Laravel');

        $emoji = $this->getLevelEmoji($level);

        $formatted = "{$emoji} *{$appName}* [{$environment}]\n";
        $formatted .= "⚠️ *Level:* " . strtoupper($level) . "\n";
        $formatted .= "🕐 *Time:* {$timestamp}\n";
        $formatted .= "📝 *Message:*\n{$message}\n";

        if (!empty($context)) {
            $formatted .= "\n📦 *Context:*\n";
            $formatted .= "```\n" . json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n```";
        }

        return mb_substr($formatted, 0, 4096);
    }

    private function getLevelEmoji(string $level): string
    {
        return match (strtolower($level)) {
            'emergency', 'alert' => '🚨',
            'critical' => '🔥',
            'error' => '❌',
            'warning' => '⚠️',
            'notice' => 'ℹ️',
            'info' => '💡',
            'debug' => '🐛',
            default => '📋',
        };
    }
}
