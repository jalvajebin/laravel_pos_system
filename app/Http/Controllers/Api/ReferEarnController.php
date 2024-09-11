<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\RedeemRequest;
use App\Models\ReferEarn;
use App\Models\ReferLog;
use App\Models\Wallet;
use App\Traits\ApiResponseHelper;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReferEarnController extends Controller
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

    public function getWallet()
    {
        $wallet = Wallet::select(
            [
                'id',
                'user_id',
                'points',
                'redeemed_points',
                'total_referrals',
                'referral_code'
            ]
        )->where("user_id", $this->user_id)->first();

        if (!isset($wallet)) {
            $wallet =  Wallet::create([
                'user_id' => $this->user_id,
                'points' => 0,
                'total_referrals' => 0,
                'referral_code' => (new LoginController)->generateReferralCode(11),
            ]);
            collect($wallet)->except(['created_at', 'deleted_at', 'updated_at']);
        }

        $wallet->redeemed_points = (int) $wallet->redeemed_points;
        return $this->respondSuccess($wallet);
    }

    public function addRefer(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'relationship' => 'required',
            'phone' => 'required',
            'email' => 'required',
            // 'course_id' => 'sometimes|required',
            'preferred_course' => 'required',
            'date' => 'required',
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }
        DB::beginTransaction();
        try {

            $refer = ReferEarn::where('phone', $request->phone)->first();

            if (isset($refer)) {
                return $this->respondError("Referred already to this phone number!");
            }

            $wallet = Wallet::where("user_id", $this->user_id)->first();
            $wallet->increment('total_referrals');
            $wallet->save();
            $refer =  ReferEarn::create([
                'name' => $request->name,
                'user_id' => $this->user_id,
                'relationship' => $request->relationship,
                'status' => 1,
                'phone' => $request->phone,
                'email' => $request->email,
                'course_id' => $request->course_id,
                'preferred_course' => $request->preferred_course,
                'referrel_code' => $wallet->referral_code,
            ]);

            DB::commit();
            return $this->respondSuccess([
                'id' => $refer->id
            ], 'Referred successfully!');
        } catch (Exception $e) {
            DB::rollback();
            return $this->respondError($e->getMessage());
        }
    }

    public function getReferDetails()
    {
        $refer =  ReferEarn::where('user_id', $this->user_id)->paginate(request()->query('per_page', 20));
        return $this->respondSuccess($refer);
    }

    public function walletLogs()
    {
        $perPage = request()->query('per_page', 20);
        $refer_history = ReferLog::select(
            [

                'transaction_type',
                'text',
                'point',
                'amount',
                'created_at',
                'status'
            ]
        )->where('user_id', $this->user_id)->orderBy('id', 'desc')->paginate($perPage);
        $refer_history->map(function ($data) {
            $data->point = (string)$data->point;
        });
        return $this->respondSuccess($refer_history);
    }

    public function redeemPoint(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'point' => 'required'
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }

        DB::beginTransaction();
        try {
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }
    }

    public function redeemRequest(Request $request)
    {
        $request->validate([
            'point' => 'required|numeric',
        ]);

        $wallet = Wallet::where('user_id', $this->user_id)->first();

        if ($request->point < 1) {
            return $this->respondError("Please enter points.");
        }

        if ($wallet->points < $request->point) {
            return $this->respondError("Redeem point is may not be greater than wallet points.");
        }

        $log = new ReferLog;
        $log->user_id = $this->user_id;
        $log->transaction_type = "Debit";
        $log->text = "Pending for approval";
        $log->amount = $request->point;
        $log->point = $request->point;
        $log->created_at = Carbon::now();
        $log->updated_at = Carbon::now();
        $log->status = 1;
        $log->save();

        $wallet->decrement('points', $request->point);
        $wallet->save();

        RedeemRequest::create([
            'log_id' => $log->id,
            'point' => $request->point,
            'user_id' => $this->user_id
        ]);

        return $this->respondSuccess("Redeem requested $request->point points");
    }

    public function referList()
    {
        $data = ReferEarn::select(['id', 'name', 'relationship', 'email', 'phone', 'status', 'course_id', 'created_at'])->where("user_id", $this->user_id)->paginate();

        $data->map(function ($data) {
            $data->status = (int) $data->status;
            $data->course = Course::where('id', $data->course_id)->withTrashed()->first();
        });

        return $this->respondSuccess($data);
    }
}
