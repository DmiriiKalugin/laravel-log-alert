<?php

namespace MessageLog;

use MessageLog\Handlers\HandlerInterface;
use MessageLog\Handlers\TelegramHandler;
use MessageLog\Handlers\SlackHandler;
use MessageLog\Handlers\DiscordHandler;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\LogRecord;
use Monolog\Level;
use Illuminate\Support\Facades\Queue;

class MessageLogHandler extends AbstractProcessingHandler
{
    private array $handlers = [];
    private bool $useAsync;

    public function __construct($level = Level::Error, bool $bubble = true)
    {
        parent::__construct($level, $bubble);
        $this->initializeHandlers();
        $this->useAsync = config('messagelog.async', false);
    }

    protected function initializeHandlers(): void
    {
        $config = config('messagelog', []);
        
        if (!($config['enabled'] ?? false)) {
            return;
        }

        $channels = $config['channels'] ?? [];

        if (isset($channels['telegram'])) {
            $this->handlers[] = new TelegramHandler($channels['telegram']);
        }

        if (isset($channels['slack'])) {
            $this->handlers[] = new SlackHandler($channels['slack']);
        }

        if (isset($channels['discord'])) {
            $this->handlers[] = new DiscordHandler($channels['discord']);
        }
    }

    protected function write(LogRecord $record): void
    {
        $level = $record->level->getName();
        $message = $record->message;
        $context = $record->context;

        if ($this->shouldThrottle($level, $message)) {
            return;
        }

        foreach ($this->handlers as $handler) {
            if ($handler->isEnabled() && $handler->shouldHandle($level)) {
                if ($this->useAsync) {
                    $this->sendAsync($handler, $level, $message, $context);
                } else {
                    $handler->send($level, $message, $context);
                }
            }
        }
    }

    private function sendAsync(HandlerInterface $handler, string $level, string $message, array $context): void
    {
        $handlerClass = get_class($handler);
        $config = $this->getHandlerConfig($handlerClass);

        Queue::push(function () use ($handlerClass, $config, $level, $message, $context) {
            $handler = new $handlerClass($config);
            $handler->send($level, $message, $context);
        });
    }

    private function getHandlerConfig(string $handlerClass): array
    {
        $channels = config('messagelog.channels', []);
        
        return match ($handlerClass) {
            TelegramHandler::class => $channels['telegram'] ?? [],
            SlackHandler::class => $channels['slack'] ?? [],
            DiscordHandler::class => $channels['discord'] ?? [],
            default => [],
        };
    }

    private function shouldThrottle(string $level, string $message): bool
    {
        $throttleConfig = config('messagelog.throttle', []);
        
        if (!($throttleConfig['enabled'] ?? false)) {
            return false;
        }

        $cacheKey = 'messagelog:throttle:' . md5($level . $message);
        $limit = $throttleConfig['limit'] ?? 5;
        $minutes = $throttleConfig['minutes'] ?? 5;

        if (function_exists('cache')) {
            $count = cache()->get($cacheKey, 0);
            
            if ($count >= $limit) {
                return true;
            }

            cache()->put($cacheKey, $count + 1, now()->addMinutes($minutes));
        }

        return false;
    }
}
