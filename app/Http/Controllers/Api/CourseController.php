<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CountryResource;
use App\Http\Resources\CourseResource;
use App\Models\AdmissionRequest;
use App\Models\Country;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\Stream;
use App\Models\CourseIntake;
use App\Models\Favoraite;
use App\Models\Intake;
use App\Models\User;
use App\Traits\ApiResponseHelper;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    use ApiResponseHelper;
    public function getAllCourse()
    {
        $search = request()->search;
        $countryId = request()->country_id;
        $universityId = request()->university_id;
        $specializationId = request()->specialization_id;
        $courseType = request()->course_type;
        $start = request()->start;
        $end = request()->end;
        $intake = request()->intake;
        $isPopular = request()->is_popular;
        $cacheTimestamp = Cache::get('courses_cache_timestamp', Carbon::now()->timestamp);
        $cacheKey = 'courses_' . md5(json_encode(request()->all())) . "_t{$cacheTimestamp}";

        $courses = Cache::remember($cacheKey, 180, function () use (
            $search,
            $countryId,
            $universityId,
            $specializationId,
            $courseType,
            $start,
            $end,
            $intake,
            $isPopular,
        ) {
            $perPage = request()->query('per_page', 20);
            $query = Course::select([
                'courses.id',
                'courses.country_id',
                'courses.university_id',
                'courses.name',
                'courses.stream',
                'courses.type',
                'courses.time',
                'courses.duration',
                'courses.start_date',
                'courses.total_fee',
                'courses.eligibility_criteria',
                'courses.is_popular',
                'courses.visa_process',
                'courses.application_process',
                'courses.description',
                'courses.requierd_documents',
                'courses.services',
                'courses.status',
                'courses.currency_id'
            ])
                ->leftJoin('course_intakes', 'course_intakes.course_id', 'courses.id')
                ->with(['university' => function ($q) {
                    $q->withCount('courses')->select(
                        [
                            'universities.id',
                            'universities.name',
                            'universities.status',
                            'universities.location',
                            'universities.estd_year',
                            'universities.email',
                            'universities.phone',
                            'universities.website',
                            'universities.description',
                            'universities.stream',
                            'universities.country_id',
                            'universities.is_popular',
                        ]
                    );
                }])
                ->orderBy('courses.id', 'DESC')
                ->where('courses.status', 1)
                ->groupBy('courses.id')
                ->when($search, function ($query) use ($search) {
                    $query->where('courses.name', 'like', "%$search%");
                })
                ->when($countryId, function ($query) use ($countryId) {
                    $query->where('courses.country_id', $countryId);
                })
                ->when($universityId, function ($query) use ($universityId) {
                    if (is_array($universityId) && count($universityId) > 0) {
                        $query->whereIn('courses.university_id', $universityId);
                    }
                })
                ->when($specializationId, function ($query) use ($specializationId) {
                    if (is_array($specializationId) && count($specializationId) > 0) {
                        $query->whereIn('courses.stream', $specializationId);
                    }
                })
                ->when($courseType, function ($query) use ($courseType) {
                    if (is_array($courseType) && count($courseType) > 0) {
                        $query->whereIn('courses.type', $courseType);
                    }
                })
                ->when(isset($start) && isset($end), function ($query) use ($start, $end) {
                    $query->whereBetween('courses.total_fee', [$start, $end]);
                })
                ->when($intake, function ($query) use ($intake) {
                    if (is_array($intake) && count($intake) > 0) {
                        $query->whereIn('course_intakes.intake_id', $intake);
                    }
                });

            if ($isPopular && !empty($isPopular)) {
                $query->where('courses.is_popular', 1);
            }

            return $query->orderBy('courses.updated_at', 'DESC')->paginate($perPage);
        });

        return $this->respondSuccess(new CourseResource($courses));
    }

    public function getCourseById($id)
    {
        $course = Course::with(['university' => function ($q) {
            $q->select("*");
        }])->where('status', 1)->where('id', $id)->first();

        if (!isset($course)) {
            return $this->respondError("Course not found!");
        }

        $country = Country::select([
            'id', 'country_name', 'country_code', 'country_description', 'created_at'
        ])->where('status', 1)->where('id', $course->country_id)->get();

        $intake = CourseIntake::select([
            'course_intakes.id as course_intake_id', 'intakes.id as intake_id', 'intakes.month'
        ])->leftJoin('intakes', 'intakes.id', 'course_intakes.intake_id')->where('course_id', $course->id)->get();

        return $this->respondSuccess([
            'id' => $course->id,
            'country_id' => CountryResource::collection($country),
            'university_id' => $course->university_id,
            'name' => $course->name,
            'stream' => Stream::where('id', $course->stream)->first()->name ?? "",
            'type' =>  CourseType::where('id', $course->type)->first()->name ?? "",
            'time' => $course->time,
            'duration' => $course->duration,
            'start_date' => Carbon::parse($course->start_date)->format("Y-m-d") ?? Carbon::now()->format("Y-m-d"),
            'total_fee' => $course->total_fee,
            'is_popular' => $course->is_popular,
            'eligibility_criteria' => $course->eligibility_criteria,
            'visa_process' => $course->visa_process,
            'application_process' => $course->application_process,
            'requierd_documents' => $course->requierd_documents,
            'services' => $course->services,
            'course_images' => $course->course_images->url ?? "",
            'university_name' => $course->university->name ?? "",
            'university_stream' => $course->university->stream ?? "",
            'university_location' => $course->university->location ?? "",
            'university_website' => $course->university->website ?? "",
            'university_description' => $course->university->description ?? "",
            'university_logo' => $course->university->logo->url ?? "",
            'currency_code' => Country::where("id", $course->currency_id)->first()->currency ?? Country::where("id", $course->country_id)->first()->currency,
            'university_logo' => $course->university->logo->url ?? "",
            'intake' => $intake,
            'is_whishlist' => Favoraite::where('type', 'course')->where('type_id', $course->id)->first() ? 1 : 0,
            'description' => $course->description
        ]);
    }

    public function admissionRequest(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'course_id' => 'required',
            'intake_month' => 'required',
            'intake_year' => 'required',
            'email' => 'required',
            'marital_status' => 'required',
            'is_travel' => 'required'
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }

        $user_id = Auth::guard('api')->user()->id;
        $admissionRequest = AdmissionRequest::where('user_id', $user_id)->where('course_id', $request->course_id)->first();
        if (isset($admissionRequest)) {
            return $this->respondError("Already applied for the course");
        }
        $course = Course::where('id', $request->course_id)->first();
        $admission_university = AdmissionRequest::where('user_id', $user_id)->where('university_id', $course->university_id)->first();
        if (isset($admission_university)) {
            return $this->respondError("You already applied to another course in the same university.");
        }

        DB::beginTransaction();
        try {
            $admissionRequest = new AdmissionRequest();
            $admissionRequest->user_id = $user_id;
            $admissionRequest->course_id = $request->input("course_id");
            $admissionRequest->intake_month = $request->input("intake_month");
            $admissionRequest->intake_year = $request->input("intake_year");
            $admissionRequest->email = $request->input("email");
            $admissionRequest->status = 1;
            $admissionRequest->marital_status = $request->marital_status;
            $admissionRequest->is_travel = $request->is_travel;
            $admissionRequest->university_id = $course->university_id ?? null;
            $admissionRequest->save();
            $this->activity([
                'title' => 'course-request',
                'note' => Auth::user()->name . ' requset a course admission',
                'type' => 'api',
                'status' => 'course-request'
            ]);
            sendPushNotification([
                'title' => 'Your Request for application is processed.',
                'body' => 'Our team will get in touch with you.',
                'user_ids' => User::where("id", $user_id)->pluck('id')->toArray(),
                'type' => 'api'
            ]);
            DB::commit();
            return $this->respondSuccess(['id' => $admissionRequest->id], "Admission Request Submitted");
        } catch (Exception $e) {
            DB::rollBack();
            return $this->respondError($e->getMessage());
        }
    }

    public function getSpecialization()
    {
        $perPage = request()->query('per_page', 20);
        $specilisation = Stream::select([
            'id',
            'name',
        ])->where('status', 1)->paginate($perPage);
        return $this->respondSuccess($specilisation);
    }

    public function getCourseType()
    {
        $course_type = CourseType::paginate();
        return $this->respondSuccess($course_type);
    }

    public function intake()
    {


        // $getAccessToken = Http::withHeaders([
        //     "Accept" => "application/json",
        //     "api-token" => "12K1w8z7keB-Mp46UcR8jqWP4SbOtQM6I-1j_RfB4nxWxjCoLLwdcCg_QYs5yP0UdZw",
        //     "user-email" => "gokul@veuz.in"
        // ])->get('https://www.universal-tutorial.com/api/getaccesstoken');
        // 

        // $get_cities = Http::withHeaders([
        //     "Authorization" => "Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7InVzZXJfZW1haWwiOiJnb2t1bEB2ZXV6LmluIiwiYXBpX3Rva2VuIjoiMTJLMXc4ejdrZUItTXA0NlVjUjhqcVdQNFNiT3RRTTZJLTFqX1JmQjRueFd4akNvTEx3ZGNDZ19RWXM1eVAwVWRadyJ9LCJleHAiOjE3MTE0NTEyNTN9.jG8u6rpl4hT2uvf0GQSQMa8x2Jy9oHrAbAocRAauk8A",
        //     "Accept"=> "application/json"
        // ])->get("https://www.universal-tutorial.com/api/cities/Kerala");

        // return json_decode($get_cities);


        $intake = Intake::leftJoin('course_intakes', 'course_intakes.intake_id', 'intakes.id')->select([
            'intakes.id',
            'intakes.month as name'
        ])->when(request()->course_id, function ($q) {
            $q->where('course_intakes.course_id', request()->course_id);
        })->get();

        return $this->respondSuccess($intake);
    }

    public function deleteAdmissionRequest($id)
    {
        $user_id = Auth::guard('api')->user()->id;
        AdmissionRequest::where('user_id', $user_id)->where('id', $id)->delete();
        sendPushNotification([
            'title' => 'Admission Request.',
            'body' => 'Your Admission Request is Removed.',
            'user_ids' => User::where("id", $user_id)->pluck('id')->toArray(),
            'type' => 'api'
        ]);
        return $this->respondSuccess("Your Application Deleted.");
    }
}
