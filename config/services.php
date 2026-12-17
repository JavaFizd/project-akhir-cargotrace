<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'open_meteo' => [
        'base_url' => 'https://api.open-meteo.com/v1',
        'timeout' => (int) env('OPEN_METEO_TIMEOUT', 6),
    ],

    'world_bank' => [
        'base_url' => 'https://api.worldbank.org/v2',
        'timeout' => (int) env('WORLD_BANK_TIMEOUT', 8),
    ],

    'rest_countries' => [
        'base_url' => 'https://restcountries.com/v3.1',
        'timeout' => (int) env('REST_COUNTRIES_TIMEOUT', 8),
    ],

    'currency' => [
        'exchange_rate_url' => 'https://open.er-api.com/v6',
        'frankfurter_url' => 'https://api.frankfurter.app',
        'timeout' => (int) env('CURRENCY_API_TIMEOUT', 6),
    ],

    'gnews' => [
        'base_url' => 'https://gnews.io/api/v4',
        'key' => env('GNEWS_API_KEY'),
        'timeout' => (int) env('GNEWS_TIMEOUT', 6),
    ],

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
        'timeout' => (int) env('GEMINI_TIMEOUT', 12),
    ],

    'aisstream' => [
        'key' => env('AISSTREAM_API_KEY'),
        'timeout' => (int) env('AISSTREAM_TIMEOUT', 4),
    ],

];
