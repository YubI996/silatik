<?php

namespace App\Http\Helpers;

use GuzzleHttp\Client;

class FirebaseService
{
    private $apiUrl = 'https://fcm.googleapis.com/v1/projects/lapor-kominfo/messages:send';
    private $serverKey;

    public function __construct()
    {
        $this->serverKey = config('services.fcm.server_key'); // Add this key in services.php
    }

    public function send_fcm($token, $title, $body)
    {
        $message = [
            'token' => $token, // FCM Device Token
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ];

        $response = $this->sendNotification($message);

        return $response;
    }

    public function sendNotification(array $message)
    {
        $client = new Client();

        try {
            $response = $client->post($this->apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getAccessToken(),
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'message' => $message,
                ],
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getAccessToken()
    {
        $credentials = json_decode(file_get_contents(config('services.fcm.credentials')), true);

        $client = new \Google\Client();
        $client->setAuthConfig($credentials);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        return $client->fetchAccessTokenWithAssertion()['access_token'];
    }
}
