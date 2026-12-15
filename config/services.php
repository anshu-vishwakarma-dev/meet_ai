<?php

return [
    'livekit' => [
        'url' => $_ENV['LIVEKIT_URL'] ?? 'wss://demo.meetmind.ai',
        'api_key' => $_ENV['LIVEKIT_API_KEY'] ?? '',
        'api_secret' => $_ENV['LIVEKIT_API_SECRET'] ?? '',
    ],
    'gemini' => [
        'api_key' => $_ENV['GEMINI_API_KEY'] ?? '',
        'model' => 'gemini-2.5-flash',
    ],
];
