<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\RedeemRequest;
use App\Models\ReferEarn;
use App\Models\ReferLog;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ReferController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:referral-earn-read', ['only' => ['index']]);
    }
    public function index()
    {
        return view('admin.refer.index', [
            'user_id' => 0
        ]);
    }

    public function getData()
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        $refer = ReferEarn::orderBy('id', 'DESC')->groupBy('user_id')->get();
        //now changing back the strict ON
        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

        return DataTables::of($refer)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('user_name', function ($data) {
                $user = User::where('id', $data->user_id)->withTrashed()->first();
                return '<a href="' . route("customer.view", $data->user_id) . '">' . $user->name . '</a>';
            })->addColumn('phone', function ($data) {
                return User::where('id', $data->user_id)->withTrashed()->first()->phone ?? "";
            })
            ->rawColumns(['user_name', 'action'])
            ->make(true);
    }

    public function viewDetails($id)
    {
        $user = User::with(['wallet', 'getBankAccount'])->where('id', $id)->first();

        if (!isset($user)) {
            abort(404);
        }


        // dd($user);
        $user_id = $user->id;
        $refers = ReferEarn::where('user_id', $user->id)->get();
        $logs = ReferLog::where('user_id', $user->id)->orderBy('id', 'DESC')->get();
        $image = env('APP_URL') . Storage::url($user->image);
        return view('admin.refer.view-detail', compact('image', 'user', 'logs', 'user_id', 'refers'));
    }

    public function storePoints(Request $request)
    {
        $request->validate([
            'earn_points' => 'required|numeric',
        ]);

        $id = $request->user_id;

        $wallet = Wallet::where('user_id', $id)->first();
        $wallet->points = $wallet->points + $request->input('earn_points');
        $store = $wallet->save();

        $log = new ReferLog;
        $log->user_id = $id;
        $log->created_at = Carbon::now();
        $log->updated_at = Carbon::now();
        $log->transaction_type = "Credit";
        $log->text = "Earned " . $request->input('earn_points') . " points";
        $log->amount = $request->input('earn_points');
        $log->point = $request->input('earn_points');
        $log = $log->save();

        if ($store == true) {
            $title = "Updated";
            $message = "Earned Points Successfully Updated";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "error";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
            'point' => $wallet->points
        ]);
    }

    public function storeRedeemPoints(Request $request)
    {
        $request->validate([
            'redeem_points' => 'required|numeric',
        ]);

        $id = $request->user_id;

        $wallet = Wallet::where('user_id', $id)->first();
        $total_redeem = $wallet->redeemed_points + $request->input('redeem_points');
        if ($wallet->points < $total_redeem) {
            $store = false;
        } else {
            $wallet->redeemed_points = $total_redeem;
            $store = $wallet->save();

            $log = new ReferLog;
            $log->user_id = $id;
            $log->transaction_type = "Debit";
            $log->text = $request->input('redeem_points') . " points redeemed";
            $log->amount = $request->input('redeem_points');
            $log->point = $request->input('redeem_points');
            $log = $log->save();
        }

        if ($store == true) {
            $title = "Updated";
            $message = "Earned Points Successfully Updated";
            $icon = "success";
            $status = true;
            $point = $total_redeem;
        } else {
            $title = "Failed";
            $message = "Redeem Is Greaterthan Earned Point";
            $icon = "error";
            $status = false;
            $point = $wallet->redeemed_points;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
            'point' => $point
        ]);
    }

    public function redeemRequestData()
    {
        $data  = RedeemRequest::where('user_id', request()->user_id)->orderBy('id', 'DESC');
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('text', function ($data) {
                return "Requested $data->point points";
            })
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })
            ->make(true);
    }


    public function redeemAccept(Request $request)
    {
        $log = ReferLog::where("id", $request->log_id)->first();
        $log->text = "Redeemed $log->point points";
        $log->save();

        $redeem = RedeemRequest::where('id', $request->id)->first();
        $redeem->status = 1;
        $redeem->save();

        $wallet = Wallet::where('user_id', $redeem->user_id)->first();
        $wallet->increment('redeemed_points', $redeem->point);
        $wallet->save();

        return response()->json(['success' => true, 'message' => "Request accepted", 'data' => $wallet]);
    }

    public function rejectRedeem(Request $request)
    {
        $log = ReferLog::where("id", $request->log_id)->first();
        $log->text = "Your redeem request is rejected!";
        $log->status = 2;
        $log->save();

        $redeem = RedeemRequest::where('id', $request->id)->first();
        $redeem->status = 2;
        $redeem->save();

        $wallet = Wallet::where('user_id', $redeem->user_id)->first();
        $wallet->increment('points', $redeem->point);
        $wallet->save();


        return response()->json(['success' => true, 'message' => "Request Rejected", 'data' => $wallet]);
    }

    public function verifyBankAccount(Request $request)
    {
        $bank_account = BankAccount::where('id', $request->id)->where('user_id', $request->user_id)->first();
        $bank_account->status = $request->status;
        $bank_account->save();

        if ($request->status == 3) {
            $message = "Edit Access Granted";
        } else {
            $message = "Verified bank account";
        }
        return response()->json(['success' => true, 'message' => $message]);
    }

    public function statusChange(Request $request)
    {
        $refer = ReferEarn::where('id', $request->id)->first();
        $refer->status = $request->status;
        $refer->save();
        return response()->json([
            'message' => 'status changed'
        ]);
    }

    public function walletPoint(Request $request)
    {
        $request->validate([
            'wallet_point' => 'required|numeric',
        ]);

        $wallet = Wallet::where('user_id', $request->user_id)->first();
        $wallet->points  = $request->wallet_point;
        $wallet->save();

        $log = new ReferLog;
        $log->user_id = $request->user_id;
        $log->created_at = Carbon::now();
        $log->updated_at = Carbon::now();
        $log->transaction_type = "Edited";
        $log->text = "Update to " . $request->wallet_point . " points";
        $log->amount = $request->wallet_point;
        $log->point = $request->wallet_point;
        $log = $log->save();

        return response()->json([
            'message' => 'Wallet point Updated',
            'data' => [
                'point' => $request->wallet_point
            ]
        ]);
    }
}
