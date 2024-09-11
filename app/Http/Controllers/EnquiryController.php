<?php

namespace App\Http\Controllers;

use App\Models\CallRequest;
use App\Models\User;
use App\Traits\ApiResponseHelper;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EnquiryController extends Controller
{
    use ApiResponseHelper;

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

    public function callRequest(Request $request)
    {
        $validate =  Validator::make($request->all(), [
            'id' => 'required',
            'type' => 'required',
            'time_from' => 'required',
            'time_to' => 'required',
            'language' => 'required'
        ]);

        if ($validate->fails()) {
            return $this->respondSuccess($validate->erorrs()->first());
        }

        DB::beginTransaction();
        try {
            $call_request = CallRequest::where("type_id", $request->id)->where('type', $request->type)->where('user_id',$this->user_id)->first();
            if (isset($call_request)) {
                return $this->respondError("Already requested");
            }
            $call = CallRequest::create([
                'user_id' => $this->user_id,
                'type_id' => $request->id,
                'type' => $request->type,
                'time_from' => $request->time_from,
                'time_to' => $request->time_to,
                'language' => $request->language
            ]);
            $this->activity([
                'title' => 'call-request',
                'note' => Auth::user()->name . "request a call",
                'type' => 'api',
                'status' => 'call-request'
            ]);

            if ($request->type == "university") {
                sendPushNotification([
                    'title' => "University Enquired successfully",
                    'body' => "We will get in touch.",
                    'user_ids' => User::where("id", $this->user_id)->pluck('id')->toArray(),
                    'type' => 'api'
                ]);
            } else {
                sendPushNotification([
                    'title' => "Course Enquired successfully",
                    'body' => "We will get in touch.",
                    'user_ids' => User::where("id", $this->user_id)->pluck('id')->toArray(),
                    'type' => 'api'
                ]);
            }

            DB::commit();
            return $this->respondSuccess([
                'id' => $call->id
            ], "Your request has been received.");
        } catch (Exception $e) {
            DB::rollBack();
            return $this->respondError($e->getMessage());
        }
    }
}
