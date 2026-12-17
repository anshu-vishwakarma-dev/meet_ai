<?php

declare(strict_types=1);

namespace App\Services;

class LiveKitService
{
    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function createToken(string $roomName, string $identity, string $participantName, bool $isHost = false): string
    {
        $cfg = (require base_path('config/services.php'))['livekit'];
        $apiKey = $cfg['api_key'] ?: 'devkey';
        $apiSecret = $cfg['api_secret'] ?: 'secret';

        $now = time();
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $payload = [
            'iss' => $apiKey,
            'sub' => $identity,
            'name' => $participantName,
            'nbf' => $now - 10,
            'exp' => $now + 7200,
            'video' => [
                'roomJoin' => true,
                'room' => $roomName,
                'canPublish' => true,
                'canSubscribe' => true,
                'canPublishData' => true,
                'roomAdmin' => $isHost,
            ],
        ];

        $segments = [
            self::base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES)),
            self::base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES)),
        ];
        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, $apiSecret, true);
        $segments[] = self::base64UrlEncode($signature);

        return implode('.', $segments);
    }
}
