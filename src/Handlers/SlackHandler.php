<?php

namespace MessageLog\Handlers;

class SlackHandler extends AbstractHandler
{
    public function send(string $level, string $message, array $context = []): bool
    {
        if (!$this->isEnabled() || !$this->shouldHandle($level)) {
            return false;
        }

        $webhookUrl = $this->config['webhook_url'] ?? null;

        if (!$webhookUrl) {
            return false;
        }

        $formattedMessage = $this->formatMessage($level, $message, $context);

        $data = [
            'text' => $formattedMessage,
            'username' => $this->config['username'] ?? 'Laravel Logger',
            'icon_emoji' => $this->config['icon_emoji'] ?? ':warning:',
        ];

        if (isset($this->config['channel'])) {
            $data['channel'] = $this->config['channel'];
        }

        return $this->sendRequest($webhookUrl, $data);
    }

    public function formatMessage(string $level, string $message, array $context = []): string
    {
        $timestamp = date('Y-m-d H:i:s');
        $environment = config('app.env', 'unknown');
        $appName = config('app.name', 'Laravel');

        $emoji = $this->getLevelEmoji($level);

        $formatted = "{$emoji} *{$appName}* [{$environment}]\n";
        $formatted .= "*Level:* " . strtoupper($level) . "\n";
        $formatted .= "*Time:* {$timestamp}\n";
        $formatted .= "*Message:*\n```\n{$message}\n```\n";

        if (!empty($context)) {
            $formatted .= "\n*Context:*\n";
            $formatted .= "```\n" . json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n```";
        }

        return $formatted;
    }

    private function getLevelEmoji(string $level): string
    {
        return match (strtolower($level)) {
            'emergency', 'alert' => ':rotating_light:',
            'critical' => ':fire:',
            'error' => ':x:',
            'warning' => ':warning:',
            'notice' => ':information_source:',
            'info' => ':bulb:',
            'debug' => ':bug:',
            default => ':page_facing_up:',
        };
    }
}
