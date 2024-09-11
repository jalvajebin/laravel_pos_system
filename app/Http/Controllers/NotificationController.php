<?php

namespace App\Http\Controllers;

use App\Jobs\NotificationJob;
use App\Models\Notification;
use App\Models\User;
use App\Traits\ApiResponseHelper;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    use ApiResponseHelper;
    protected $user_id;

    public function __construct()
    {
        $user = Auth::guard('api')->user();

        if (!isset($user) || empty($user)) {
            throw new HttpResponseException($this->respondError("Unauthorized", 401));
        }

        $this->user_id = $user->id;
    }
    public function getNotification()
    {
        $notification = Notification::select([
            'id',
            'title',
            'description',
            'created_at'
        ])->where('user_id', $this->user_id)->where('type', 'api')->latest()->paginate();

        $notification->map(function ($data) {
            $data->status = 1;
            $data->save();
        });

        return $this->respondSuccess($notification);
    }


    public function pushNotifcation()
    {
        $validate = Validator::make(request()->all(), [
            'title' => 'required',
            'body' => 'required'
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }

        $data = [
            'title' => request()->title,
            'body' => request()->body,
            'type' => 'api',
            'user_ids' => User::pluck('id')->toArray(),
        ];

        $data = [
            'title' => request()->title,
            'body' => request()->body,
            'type' => 'api',
            'announcement' => 0,
            'user_ids' => User::where('is_admin', 0)->where('status', 1)->pluck('id')->toArray(),
        ];
        NotificationJob::dispatch($data, Auth::user()->id);
        return $this->respondSuccess([], 'success');
    }

}
