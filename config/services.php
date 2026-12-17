<?php

return [
    'livekit' => [
        'url' => $_ENV['LIVEKIT_URL'] ?? 'wss://demo.meetmind.ai',
        'api_key' => $_ENV['LIVEKIT_API_KEY'] ?? '',
        'api_secret' => $_ENV['LIVEKIT_API_SECRET'] ?? '',
    ],
    'gemini' => [
        'api_key' => $_ENV['GEMINI_API_KEY'] ?? '',
        'model' => $_ENV['GEMINI_MODEL'] ?? 'gemini-3.5-flash-lite',
    ],
    'wapzapp' => [
        'enabled' => ($_ENV['WAPZAPP_ENABLED'] ?? 'true') === 'true',
        'base_url' => $_ENV['WAPZAPP_BASE_URL'] ?? 'https://wapzapp.itways.in/api',
        'api_key' => $_ENV['WAPZAPP_API_KEY'] ?? '',
        'session_token' => $_ENV['WAPZAPP_SESSION_TOKEN'] ?? '',
        'username' => $_ENV['WAPZAPP_USERNAME'] ?? '',
        'channel_id' => $_ENV['WAPZAPP_CHANNEL_ID'] ?? '',
    ],
];
