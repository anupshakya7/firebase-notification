<?php

namespace App\Services;

use Exception;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleAccessTokenService
{
    public static function getAccessToken()
    {
        try {
            $serviceAccount = json_decode(file_get_contents(config_path('ward-1-token.json')), true);

            $privateKey = $serviceAccount['private_key'];
            $clientEmail = $serviceAccount['client_email'];
            $now = time();

            $jwtPayload = [
                'iss' => $clientEmail,
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $now,
                'exp' => $now + 3600
            ];

            $jwt = JWT::encode($jwtPayload, $privateKey, 'RS256');
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt
            ]);

            Log::info("Response coming from google fcm");
            Log::info($response);
            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            throw new Exception('Failed to get access token.');
        } catch (Exception $e) {
            return null;
        }
    }
}
