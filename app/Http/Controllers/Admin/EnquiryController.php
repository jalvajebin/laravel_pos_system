<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallRequest;
use App\Models\User;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:university-management-modify', ['only' => ['changeUniversityEnquiryStatus']]);
        $this->middleware('permission:course-management-modify', ['only' => ['changeCourseEnquiryStatus']]);
    }
    public function courseEnquiry(Request $request)
    {
        $course = CallRequest::Where('type', 'course')->orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $courseHtml = view('admin.course-enquiry.enquiry-result', compact('course'))->render();
            return response()->json([
                'status' => true,
                'course' => $courseHtml,
            ]);
        }
        return view('admin.course-enquiry.index', compact('course'));
    }

    public function universityEnquiry(Request $request)
    {
        $university = CallRequest::Where('type', 'university')->orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $universityHtml = view('admin.university-enquiry.enquiry-result', compact('university'))->render();
            return response()->json([
                'status' => true,
                'course' => $universityHtml,
            ]);
        }
        return view('admin.university-enquiry.index', compact('university'));
    }

    public function changeUniversityEnquiryStatus(Request $request)
    {
        $id = $request->id;
        $value = $request->value;
        $admission = CallRequest::find($id);
        $admission->status = $value;
        $admission->save();

        $user_id = $admission->updated_by;
        $user = User::where('id', $user_id)->get();
        $username = $user[0]->name;

        if ($value == 2) {
            sendPushNotification([
                'title' => "Thank you for enquiring university",
                'body' => "Thank you for enquiring university.",
                'user_ids' => User::where("id", $admission->user_id)->pluck('id')->toArray(),
                'type' => 'api'
            ]);
        }


        return response()->json([
            "title" => "Added",
            "message" => "Status Successfully Changed",
            "icon" => "success",
            "status" => true,
            "username" => $username
        ]);
    }

    public function changeCourseEnquiryStatus(Request $request)
    {
        $id = $request->id;
        $value = $request->value;
        $admission = CallRequest::find($id);
        $admission->status = $value;
        $admission->save();

        $user_id = $admission->updated_by;
        $user = User::where('id', $user_id)->get();
        $username = $user[0]->name;

        sendPushNotification([
            'title' => "Thank you for enquiring course",
            'body' => "Thank you for enquiring course.",
            'user_ids' => User::where("id", $admission->user_id)->pluck('id')->toArray(),
            'type' => 'api'
        ]);

        return response()->json([
            "title" => "Added",
            "message" => "Status Successfully Changed",
            "icon" => "success",
            "status" => true,
            "username" => $username
        ]);
    }
}
