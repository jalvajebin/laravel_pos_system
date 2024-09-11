<?php

namespace App\Http\Controllers;

use App\Models\AdmissionRequest;
use App\Models\CallRequest;
use App\Models\Country;
use App\Models\Qualification;
use App\Models\ServiceRequest;
use App\Models\University;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:App-Customer-read', ['only' => ['index']]);
    }
    public function index()
    {
        return view("admin.customers.index");
    }

    public function getData()
    {
        $customer = User::where('is_admin', 0)->where('status',1)->orderBy('id', 'desc');

        return DataTables::of($customer)
            ->addIndexColumn()
            ->addColumn('country', function ($data) {
                return Country::where('id', $data->country_id)->first()->country_name ?? "";
            })
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })
            ->editColumn('highest_qualification', function ($data) {
                return Qualification::where('id', $data->highest_qualification)->first()->name ?? "";
            })
            ->make(true);
    }

    public function viewDetails($id)
    {

        $user = User::with(['country' => function ($q) {
            $q->select(['id', 'country_name']);
        }, 'state', 'wallet'])->where("id", $id)->first();

        if (!isset($user)) {
            abort(404);
        }
        $user->image = env("APP_URL") . Storage::url($user->image);
        $course_applications = $this->course_request()->with(['course'])->where("user_id", $id)->get();

        $university_enquiry_data = $this->call_request("university")->get();

        $university_enquiry_data->map(function ($data) {
            $data->university = University::where('id', $data->type_id)->first();
        });

        $course_enquiry_data = $this->call_request("course")->where('user_id', $id)->get();

        $service_applications = ServiceRequest::with(['Service', 'country'])->where('user_id', $id)->get();

        return view('admin.customers.view', [
            'user' => $user,
            'course_request' =>  $this->course_request()->where('user_id', $id)->count(),
            'service_request' => $this->service_request()->where('user_id', $id)->count(),
            'university_enquiry' => $this->call_request('university')->where('user_id', $id)->count(),
            'course_enquiry' => $this->call_request('course')->where('user_id', $id)->count(),
            'course_applications' => $course_applications,
            'service_applications' => $service_applications,
            'university_enquiry_data' => $university_enquiry_data,
            'course_enquiry_data' => $course_enquiry_data
        ]);
    }


    public function course_request()
    {
        return AdmissionRequest::query();
    }

    public function service_request()
    {
        return ServiceRequest::query();
    }

    public function call_request($type)
    {
        return CallRequest::where('type', $type);
    }
}
