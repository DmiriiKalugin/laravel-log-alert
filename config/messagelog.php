<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enable/Disable Message Log
    |--------------------------------------------------------------------------
    |
    | Master switch to enable or disable sending logs to messengers.
    |
    */
    'enabled' => env('MESSAGELOG_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Async Processing
    |--------------------------------------------------------------------------
    |
    | Use Laravel queues for asynchronous message delivery.
    | Requires queue driver to be configured.
    |
    */
    'async' => env('MESSAGELOG_ASYNC', false),

    /*
    |--------------------------------------------------------------------------
    | Throttling
    |--------------------------------------------------------------------------
    |
    | Prevent sending too many duplicate messages within a time window.
    |
    */
    'throttle' => [
        'enabled' => env('MESSAGELOG_THROTTLE_ENABLED', true),
        'limit' => env('MESSAGELOG_THROTTLE_LIMIT', 5),
        'minutes' => env('MESSAGELOG_THROTTLE_MINUTES', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Messenger Channels
    |--------------------------------------------------------------------------
    |
    | Configuration for each messenger channel.
    |
    */
    'channels' => [

        'telegram' => [
            'enabled' => env('TELEGRAM_ENABLED', false),
            'bot_token' => env('TELEGRAM_BOT_TOKEN'),
            'chat_id' => env('TELEGRAM_CHAT_ID'),
            'levels' => ['emergency', 'alert', 'critical', 'error'],
            'timeout' => 5,
            'connect_timeout' => 3,
        ],

        'slack' => [
            'enabled' => env('SLACK_ENABLED', false),
            'webhook_url' => env('SLACK_WEBHOOK_URL'),
            'channel' => env('SLACK_CHANNEL'),
            'username' => env('SLACK_USERNAME', 'Laravel Logger'),
            'icon_emoji' => env('SLACK_ICON_EMOJI', ':warning:'),
            'levels' => ['emergency', 'alert', 'critical', 'error'],
            'timeout' => 5,
            'connect_timeout' => 3,
        ],

        'discord' => [
            'enabled' => env('DISCORD_ENABLED', false),
            'webhook_url' => env('DISCORD_WEBHOOK_URL'),
            'username' => env('DISCORD_USERNAME', 'Laravel Logger'),
            'avatar_url' => env('DISCORD_AVATAR_URL'),
            'levels' => ['emergency', 'alert', 'critical', 'error'],
            'timeout' => 5,
            'connect_timeout' => 3,
        ],

    ],

];
