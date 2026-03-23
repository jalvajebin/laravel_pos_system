<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

class Push2Notification implements ShouldQueue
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

    /**
     * Execute the job.
     *
     * @return void
     */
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

        $factory = (new Factory)->withServiceAccount(config('services.firebase.credentials'));

        $messaging = $factory->createMessaging();

        $message = CloudMessage::new()
            ->withNotification([
                'title' => $data['title'],
                'body' => $data['body'],
            ]);

        $messaging->sendMulticast($message, $token);

        return ['success' => true];

        // $headers = [
        //     'Authorization' => 'Bearer ' . env('FIREBASE_SERVER_KEY'),
        //     'Content-Type' => 'application/json',
        // ];

        // $datas = [
        //     "registration_ids" => $token,
        //     "notification" => [
        //         "title" => $data['title'],
        //         "body" => $data['body'],
        //     ]
        // ];
        // $result = Http::withHeaders($headers)->post('https://fcm.googleapis.com/fcm/send', $datas);u
    }
}
