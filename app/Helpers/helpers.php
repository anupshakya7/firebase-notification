<?php

use App\Models\UserDevice;
use App\Services\GoogleAccessTokenService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

function sendPushNotification(int $userId, int $orderId, string $title, string $body){
    $tokens = UserDevice::where('user_id', $userId)->pluck('fcm_token');

    if($tokens->count() > 0){
        $accessToken = GoogleAccessTokenService::getAccessToken();

        foreach($tokens as $token){
            try{
                $url = "https://fcm.googleapis.com/v1/projects/ward-1-lmc/messages:send";
                $payload = [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $title,
                            'body' => $body
                        ],
                        'data' => [
                            'user_id' => strval($userId),
                            'order_id' => strval($orderId)
                        ],
                        'android' => [
                            'direct_boot_ok' => true
                        ]
                    ]
                ];

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '. $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url,$payload);

                $responseBody = $response->json();
                if(isset($responseBody['error'])){
                    UserDevice::where('fcm_token', $token)->delete();
                }
                Log::info($responseBody);
            }catch(Exception $e){
                UserDevice::where('fcm_token', $token)->delete();
                Log::error("FCM failed for {$token}: ".$e->getMessage());
            }
        }
    }
}