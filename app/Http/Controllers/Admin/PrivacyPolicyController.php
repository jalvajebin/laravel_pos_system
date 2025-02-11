<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TermAndCondition;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:privacy-policy-read', ['only' => ['privacyPolicy']]);
        $this->middleware('permission:privacy-policy-modify', ['only' => ['privacyPolicyUpdate']]);
         
    }
    public function privacyPolicy(Request $request)
    {
        $termAndConditions = TermAndCondition::first();
        return view('admin.privacy-policy.index', compact('termAndConditions'));
    }

    public function privacyPolicyUpdate(Request $request, $id)
    {
        // dd($request->all());
        $message = "You Have Made No Changes To Save";
        $status = false;
        $request->validate(
            [
                'title' => 'required|min:4|max:50',
                'description' => 'required',
                'privacy_policy' => 'required',
            ]
        );
        $termAndCondition = TermAndCondition::findOrFail($id);
        $termAndCondition->title = $request->input('title');
        $termAndCondition->description = $request->input('description');
        $termAndCondition->privacy_policy = $request->input('privacy_policy');
        $termAndCondition->save();
        if ($termAndCondition->wasChanged()) {
            $message = "You Have Successfully Updated";
            $status = true;
        }
        return response()->json([
            'message' => $message,
            'status' => $status,
        ]);
    }
}
