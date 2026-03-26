<?php

namespace MessageLog\Handlers;

class DiscordHandler extends AbstractHandler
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

        $color = $this->getLevelColor($level);
        $environment = config('app.env', 'unknown');
        $appName = config('app.name', 'Laravel');
        $timestamp = date('Y-m-d H:i:s');

        $embed = [
            'title' => "{$appName} [{$environment}]",
            'description' => $message,
            'color' => $color,
            'timestamp' => date('c'),
            'fields' => [
                [
                    'name' => 'Level',
                    'value' => strtoupper($level),
                    'inline' => true,
                ],
                [
                    'name' => 'Environment',
                    'value' => $environment,
                    'inline' => true,
                ],
            ],
        ];

        if (!empty($context)) {
            $contextString = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (strlen($contextString) > 1024) {
                $contextString = substr($contextString, 0, 1020) . '...';
            }
            $embed['fields'][] = [
                'name' => 'Context',
                'value' => "```json\n{$contextString}\n```",
                'inline' => false,
            ];
        }

        $data = [
            'username' => $this->config['username'] ?? 'Laravel Logger',
            'avatar_url' => $this->config['avatar_url'] ?? null,
            'embeds' => [$embed],
        ];

        return $this->sendRequest($webhookUrl, $data);
    }

    public function formatMessage(string $level, string $message, array $context = []): string
    {
        return $message;
    }

    private function getLevelColor(string $level): int
    {
        return match (strtolower($level)) {
            'emergency', 'alert', 'critical' => 0xFF0000,
            'error' => 0xDC143C,
            'warning' => 0xFFA500,
            'notice' => 0x1E90FF,
            'info' => 0x00CED1,
            'debug' => 0x808080,
            default => 0x3498DB,
        };
    }
}
