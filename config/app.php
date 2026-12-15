<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'MeetMind AI',
    'tagline' => $_ENV['APP_TAGLINE'] ?? 'Meet. Discuss. Understand. Execute.',
    'env' => $_ENV['APP_ENV'] ?? 'development',
    'debug' => ($_ENV['APP_DEBUG'] ?? 'true') === 'true',
    'timezone' => 'Asia/Kolkata',
    'version' => '2.4.0',
];
