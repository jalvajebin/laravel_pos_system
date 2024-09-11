<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;


trait NotificationTrait
{
    public function sendPushNotification($data)
    {
        $headers = [
            'Authorization' => 'Bearer ' . env('FIREBASE_SERVER_KEY'),
            'Content-Type' => 'application/json',
        ];

        $data = [
            "registration_ids" => $data['token'],
            "notification" => [
                "title" => $data['title'] ,
                "body" => $data['body'],
            ]
        ];

        $result = Http::withHeaders($headers)->post('https://fcm.googleapis.com/fcm/send', $data);

        return json_decode($result);
    }
}
