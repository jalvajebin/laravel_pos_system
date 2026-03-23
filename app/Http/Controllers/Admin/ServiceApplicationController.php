<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:service-application-read', ['only' => ['index']]);
        $this->middleware('permission:service-application-modify', ['only' => ['changeStatusRequest']]);
    }
    public function index(Request $request)
    {
        $services = ServiceRequest::orderBy('id', 'DESC')->get();
        $countries = Country::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $serviceApplicationHtml = view('admin.service-application.application-result', compact('serviceRequests',))->render();
            return response()->json([
                'status' => true,
                'message' => ' result',
                'serviceApplicationHtml' => $serviceApplicationHtml,
            ]);
        }
        return view('admin.service-application.index', compact('services', 'countries'));
    }

    public function view($id)
    {
        $data = ServiceRequest::find($id);
        $meta_data = json_decode($data->meta_data);

        $view = view('admin.service-application.details-view', compact('meta_data', 'data'))->render();

        return response()->json([
            'status' => true,
            'data' => $view
        ]);
    }

    public function changeStatusRequest(Request $request)
    {
        $id = $request->id;
        $value = $request->value;
        $admission = ServiceRequest::find($id);
        $admission->status = $value;
        $admission->save();

        if ($value == 2) {
            sendPushNotification([
                'title' => "Service Request Completed.",
                'body' => "Service Request Completed.",
                'user_ids' => User::where("id", $admission->user_id)->pluck('id')->toArray(),
                'type' => 'api',
            ]);
        }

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
