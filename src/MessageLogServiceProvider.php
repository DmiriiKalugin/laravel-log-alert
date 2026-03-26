<?php

namespace MessageLog;

use Illuminate\Support\ServiceProvider;

class MessageLogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/messagelog.php',
            'messagelog'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/messagelog.php' => config_path('messagelog.php'),
            ], 'messagelog-config');
        }
    }
}
