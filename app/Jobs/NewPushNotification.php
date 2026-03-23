<?php

namespace App\Jobs;

use App\Http\Controllers\NotificationController;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

class NewPushNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $tries = 3;
    protected $timeout = 500;

    protected $data;
    protected $user_id;
    public function __construct($data, $user_id)
    {
        $this->data = $data;
        $this->user_id = $user_id;
    }


    public function handle()
    {
        $data = $this->data;
        $token = array();
        foreach ($data['user_ids'] as $user_id) {
            $user = User::where('id', $user_id)->first();
            array_push($token, $user->fcm_token);
            Notification::create([
                "title" => $data['title'],
                "description" => $data['body'],
                'user_id' => $user_id,
                'type' => $data['type'],
                'created_by' => $this->user_id ?? null,
                'updated_by' => $this->user_id ?? null,
                'announcement' => $data['announcement'] ?? 0
            ]);
        }

        $noti = (new NotificationController);
        $noti->sendFirebaseNotification($token, $data['title'], $data['body'], base_path('firebase.json'));

        // $factory = (new Factory)->withServiceAccount(config('services.firebase.credentials'));

        // $messaging = $factory->createMessaging();

        // $message = CloudMessage::new()
        //     ->withNotification([
        //         'title' => $data['title'],
        //         'body' => $data['body'],
        //     ]);

        // $messaging->sendMulticast($message, $token);

        return ['success' => true];
    }
}
