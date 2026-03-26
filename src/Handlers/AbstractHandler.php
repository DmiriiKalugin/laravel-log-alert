<?php

namespace MessageLog\Handlers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

abstract class AbstractHandler implements HandlerInterface
{
    protected Client $client;
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config;
        $this->client = new Client([
            'timeout' => $config['timeout'] ?? 5,
            'connect_timeout' => $config['connect_timeout'] ?? 3,
        ]);
    }

    public function isEnabled(): bool
    {
        return ($this->config['enabled'] ?? false) === true;
    }

    public function shouldHandle(string $level): bool
    {
        $allowedLevels = $this->config['levels'] ?? ['error', 'critical', 'alert', 'emergency'];
        return in_array(strtolower($level), array_map('strtolower', $allowedLevels));
    }

    public function formatMessage(string $level, string $message, array $context = []): string
    {
        $timestamp = date('Y-m-d H:i:s');
        $environment = config('app.env', 'unknown');
        $appName = config('app.name', 'Laravel');

        $formatted = "🔔 *{$appName}* [{$environment}]\n";
        $formatted .= "⚠️ *Level:* " . strtoupper($level) . "\n";
        $formatted .= "🕐 *Time:* {$timestamp}\n";
        $formatted .= "📝 *Message:*\n{$message}\n";

        if (!empty($context)) {
            $formatted .= "\n📦 *Context:*\n";
            $formatted .= "```\n" . json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n```";
        }

        return $formatted;
    }

    protected function sendRequest(string $url, array $data): bool
    {
        try {
            $response = $this->client->post($url, [
                'json' => $data,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
            ]);

            return $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;
        } catch (GuzzleException $e) {
            Log::error('MessageLog failed to send message', [
                'handler' => static::class,
                'error' => $e->getMessage(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('MessageLog unexpected error', [
                'handler' => static::class,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
