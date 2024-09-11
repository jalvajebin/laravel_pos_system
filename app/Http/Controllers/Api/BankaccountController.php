<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Traits\ApiResponseHelper;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BankaccountController extends Controller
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
    public function getBankAccounts()
    {
        $bankAccounts = BankAccount::where('user_id', $this->user_id)->latest()->first();
        return $this->respondSuccess(collect($bankAccounts)->except(['deleted_at', 'updated_at']));
    }

    public function addBankAccount(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => "required",
            'account_number' => "required|confirmed",
            'ifsc_code' => 'required',
            'branch_name' => 'required'
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }

        $check_status = BankAccount::where('user_id', $this->user_id)->where('id', $request->id)->where('status', 2)->first();
        if (isset($check_status)) {
            return $this->respondError("Bank account is verified you can't modify", 404);
        }
        DB::beginTransaction();
        try {
            $bank_account = BankAccount::updateOrCreate(
                [
                    'id' => $request->id
                ],
                [
                    'user_id' => $this->user_id,
                    'name' => $request->name,
                    'account_number' => $request->account_number,
                    'ifsc_code' => $request->ifsc_code,
                    'branch_name' => $request->branch_name,
                    'bank_name' => $request->bank_name,
                    'status' => $request->status ?? 1
                ]
            );

            DB::commit();

            $message = (isset($request->id)) ? "Bank account updated!" : "Bank account added!";
            return $this->respondSuccess([
                'id' => $bank_account->id
            ], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->respondError($e->getMessage());
        }
    }
}
