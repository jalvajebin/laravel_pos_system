<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AdmissionRequestController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:course-application-read', ['only' => ['index']]);
        $this->middleware('permission:course-application-modify', ['only' => ['changeStatusRequest']]);
    }
    public function index(Request $request)
    {
        $admission = AdmissionRequest::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $admissionHtml = view('admin.admission-request.admission-result', compact('admission',))->render();
            return response()->json([
                'status' => true,
                'admission' => $admissionHtml,
            ]);
        }
        return view('admin.admission-request.index', compact('admission'));
    }

    public function view($id)
    {
        $data = AdmissionRequest::find($id);

        $view = view('admin.admission-request.details-view', compact('data'))->render();

        return response()->json([
            'status' => true,
            'data' => $view
        ]);
    }

    public function changeStatusRequest(Request $request)
    {
        $id = $request->id;
        $value = $request->value;
        $admission = AdmissionRequest::find($id);
        $admission->status = $value;
        $admission->save();
        switch ($request->value) {
            case 1:
                $title = "Your request for admission status is changed.";
                $body = "Your Application Processing";
                break;
            case 2:
                $title = "Your offer letter has been initiated.";
                $body = "Now you are eligible for a mock interview";
                break;
            case 3:
                $title = "Your request for admission status is changed.";
                $body = "Your mock interview completed. We will contact soon.";
                break;
            case 4:
                $title = "Your request for admission status is changed.";
                $body = "Interview has been conducted . We will contact soon.";
                break;
            case 5:
                $title = "Your request for admission status is changed.";
                $body = "Your university is confirmed.";
                break;
            case 6:
                $title = "Your request for admission status is changed.";
                $body = "Visa processed";
                break;
            case 7:
                $title = "Your request for admission status is changed.";
                $body = "All the best for your successfull journey";
                break;
        }
        sendPushNotification([
            'title' => $title,
            'body' => $body,
            'user_ids' => User::where("id", $admission->user_id)->pluck('id')->toArray(),
            'type' => 'api'
        ]);
        $user_id = $admission->updated_by;
        $user = User::where('id', $user_id)->get();
        $username = $user[0]->name;

        return response()->json([
            "title" => "Added",
            "message" => "Status Successfully Changed",
            "icon" => "success",
            "status" => true,
            "username" => $username
        ]);
    }
}
