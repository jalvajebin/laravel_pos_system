<?php

namespace App\Http\Controllers;

use App\Models\AdmissionRequest;
use App\Models\CallRequest;
use App\Models\Country;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\University;
use App\Traits\ApiResponseHelper;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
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

    public function courseRequestHistory()
    {
        $perPage = request()->query('per_page', 20);
        $admission_request = AdmissionRequest::select(
            [
                "admission_requests.id",
                "admission_requests.user_id",
                "admission_requests.course_id",
                "admission_requests.intake_month",
                "admission_requests.intake_year",
                "admission_requests.email",
                "admission_requests.status",
                "admission_requests.created_at",
                "admission_requests.is_travel",
                "courses.name as course_name",
                "courses.time as course_time",
                "courses.duration",
                "courses.start_date",
                "courses.total_fee",
                "courses.type",
                'courses.id as course_id',
                'courses.university_id',
                'courses.country_id'
            ]
        )->leftJoin('courses', 'courses.id', 'admission_requests.course_id')->where("admission_requests.user_id", $this->user_id)->where(function ($query) {
            $query->where('courses.name', 'like', '%' . request()->search . '%');
        })->orderBy('admission_requests.id', 'DESC')->paginate($perPage);

        $admission_request->map(function ($data) {
            $country = Country::where("id", $data->country_id)->first();
            $data->currency = $country->currency ?? "";
            $data->type = CourseType::where('id', $data->type)->first()->name ?? "";
            $university = University::where('id', $data->university_id)->withTrashed()->first();
            $data->university_name = $university->name ?? "";
            $data->university_logo = $university->logo->url ?? "";
            $data->university_location = $university->location ?? "";
            $data->status = (int) $data->status;
        });

        return $this->respondSuccess($admission_request);
    }

    public function serviceRequestHistory()
    {
        $perPage = request()->query('per_page', 20);
        $service = ServiceRequest::select(
            [
                'id',
                "service_id",
                "user_id",
                "country_id",
                "status",
                "meta_data",
                "university_id",
                "course_id",
                "created_at"
            ]
        )->where('user_id', $this->user_id)->paginate($perPage);

        $service->map(function ($data) {
            $service = Service::where('id', $data->service_id)->first();
            $data->name = $service->service_name ?? "";
            $data->description = $service->service_description ?? "";
            $data->image = $service->service_images->url ?? "";
        });
        return $this->respondSuccess($service);
    }


    public function courseCallRequest()
    {
        $call_request =  CallRequest::where('type', 'course')->where('user_id', $this->user_id)->paginate(request()->query('per_page', 20));
        $call_request->map(function ($data) {
            $course = Course::where('id', $data->type_id)->first();
            $course->course_image = $course->course_images->url;
            $course->makeHidden(['course_images', 'media']);
            $data->course = $course;
        });
        return $this->respondSuccess($call_request);
    }

    public function universityCallRequest()
    {
        $call_request =  CallRequest::where('type', 'university')->where('user_id', $this->user_id)->paginate(request()->query('per_page', 20));
        $call_request->map(function ($data) {
            $university = University::where('id', $data->type_id)->first();
            $data->university = $university;
        });
        return $this->respondSuccess($call_request);
    }

    public function getCallRequest()
    {
        $call_request =  CallRequest::select(
            [
                "id",
                "type_id",
                "type",
                "time_from",
                "time_to",
                "language",
                "created_at",
                "status"
            ]
        )->where('user_id', $this->user_id)->paginate(request()->query('per_page', 20));
        return $this->respondSuccess($call_request);
    }

    public function checkCourseStatus($id)
    {
        $data = AdmissionRequest::where("id", $id)->first();

        if (!isset($data)) {
            return $this->respondError("not found!");
        }

        return $this->respondSuccess([
            'status' => (int)  $data->status
        ]);
    }
}
