<?php

namespace MessageLog\Handlers;

interface HandlerInterface
{
    /**
     * Send log message to messenger
     *
     * @param string $level Log level (error, warning, info, etc.)
     * @param string $message Log message
     * @param array $context Additional context data
     * @return bool Success status
     */
    public function send(string $level, string $message, array $context = []): bool;

    /**
     * Check if handler is enabled and configured
     *
     * @return bool
     */
    public function isEnabled(): bool;

    /**
     * Check if this log level should be handled
     *
     * @param string $level
     * @return bool
     */
    public function shouldHandle(string $level): bool;

    /**
     * Format message for specific messenger
     *
     * @param string $level
     * @param string $message
     * @param array $context
     * @return string
     */
    public function formatMessage(string $level, string $message, array $context = []): string;
}
