<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $tries = 3;
    protected $timeout = 500;

    protected $data;
    protected $user_id;
    public function __construct($data, $user_id = null)
    {
        $this->data = $data;
        $this->user_id  = $user_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = $this->data;
        $users = collect($data['user_ids']);
        $split_user =  $users->chunk(1000)->toArray();
        unset($data['user_ids']);
        foreach ($split_user as $user) {
            $data['user_ids'] = $user;
            PushNotification2::dispatch($data, $this->user_id)->delay(now()->addSeconds(1));
        }
    }

}
