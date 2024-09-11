<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\AdmissionRequest;
use App\Models\Country;
use App\Models\Course;
use App\Models\CourseIntake;
use App\Models\CourseType;
use App\Models\Intake;
use App\Models\Stream;
use App\Models\University;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CourseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:course-management-read', ['only' => ['index']]);
        $this->middleware('permission:course-management-add', ['only' => ['create']]);
        $this->middleware('permission:course-management-modify', ['only' => ['edit']]);
        $this->middleware('permission:course-management-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        // $course = Course::orderBy('id', 'DESC')->get();

        // if ($request->ajax()) {
        //     $html = view('admin.course.course-result', compact('course'))->render();

        //     return response()->json([
        //         'html' => $html,
        //     ]);
        // }

        return view('admin.course.index');
    }

    public function getData()
    {
        $course = Course::with(['university'])->orderBy('id', 'DESC');

        return DataTables::of($course)
            ->addIndexColumn()
            ->addColumn('image', function ($data) {
                return $data->course_images->url ?? asset('assets/images/flags/emty.png');
            })
            ->addColumn('thumb', function ($data) {
                return $data->course_images->thumbnail ?? asset('assets/images/flags/emty.png');
            })
            ->addColumn('university', function ($data) {
                return $data->university->name ?? "";
            })
            ->addColumn('country', function ($data) {
                return $data->country->country_name ?? "";
            })
            ->editColumn('total_fee', function ($data) {
                $currency = $data->country->currency;
                return $currency . ' ' . $data->total_fee;
            })->editColumn('created_by', function ($data) {
                return ucfirst(createdBy($data->created_by));
            })->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })
            ->make(true);
    }

    public function create()
    {
        $country = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        $intake = Intake::orderBy('id', 'ASC')->get();
        $course_type = CourseType::orderBy('id', 'ASC')->get();
        $stream = Stream::orderBy('id', 'ASC')->where('status', 1)->get();
        return view('admin.course.create', compact('country', 'intake', 'course_type', 'stream'));
    }

    public function getUniversity(Request $request)
    {
        $id = $request->id;
        $university = University::where('country_id', $id)->where('status', 1)->orderBy('id', 'ASC')->get();
        return response()->json([
            'status' => true,
            'university' => $university,
        ]);
    }

    public function store(CourseRequest $request)
    {
        $course = new Course;
        $course->country_id = $request->input('country');
        $course->university_id = $request->input('university');
        $course->name = $request->input('course_name');
        $course->stream = $request->input('stream');
        $course->start_date = $request->input('start_date');
        $course->is_popular = $request->input('populer');
        $course->application_process = $request->input('application_process');
        $course->description = $request->input('description');
        $course->requierd_documents = $request->input('requierd_docs');
        $course->services = $request->input('services');
        $course->type = $request->input('type');
        $course->time = $request->input('time');
        $course->duration = $request->input('duration');
        $course->total_fee = $request->input('fees');
        $course->eligibility_criteria = $request->input('eligibility');
        $course->visa_process = $request->input('visa_process');
        $course->currency_id = $request->input('currency');
        $course->status = 1;

        if ($request->hasFile('image')) {
            $course->addMediaFromRequest('image')->toMediaCollection('course_images');
        }

        $store = $course->save();

        $intakes = $request->input('intake');
        if ($intakes) {
            foreach ($intakes as $intake) {
                CourseIntake::create([
                    'course_id' => $course->id,
                    'intake_id' => $intake,

                ]);
            }
        }

        if ($store == true) {
            $title = "Added";
            $message = "Course Added Successfully";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $course = Course::find($id);

        if ($course->status == 1) {
            $course->status = 0;
        } else {
            $course->status = 1;
        }
        $course->save();
        return response()->json([
            "title" => "Added",
            "message" => "Status Successfully Changed",
            "icon" => "success",
            "status" => true,
        ]);
    }



    public function edit($id)
    {
        $course = Course::find($id);
        $intake = Intake::orderBy('id', 'ASC')->get();
        $country = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        $course_type = CourseType::orderBy('id', 'ASC')->get();
        $stream = Stream::orderBy('id', 'ASC')->where('status', 1)->get();
        return view('admin.course.edit', compact('course', 'country', 'intake', 'course_type', 'stream'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'max:2048|mimes:png,jpg,jpeg',
            'course_name' => 'required',
            'country' => 'required',
            'stream' => 'required',
            // 'start_date' => 'required',
            'duration' => 'required',
            'eligibility' => 'required',
            'description' => 'required',
            'university' => 'required',
            'type' => 'required',
            'time' => 'required',
            'intake' => 'required',
            'fees' => 'required|numeric',
            'requierd_docs' => 'required'
        ]);

        $message = "You Have Made No Changes To Save";
        $title = "Failed";
        $icon = "danger";
        $status = false;

        $course = Course::find($id);;
        $course->country_id = $request->input('country');
        $course->university_id = $request->input('university');
        $course->name = $request->input('course_name');
        $course->stream = $request->input('stream');
        $course->start_date = $request->input('start_date');
        $course->is_popular = $request->input('populer');
        $course->application_process = $request->input('application_process');
        $course->description = $request->input('description');
        $course->requierd_documents = $request->input('requierd_docs');
        $course->services = $request->input('services');
        $course->type = $request->input('type');
        $course->time = $request->input('time');
        $course->duration = $request->input('duration');
        $course->total_fee = $request->input('fees');
        $course->eligibility_criteria = $request->input('eligibility');
        $course->visa_process = $request->input('visa_process');
        $course->status = 1;

        $intakes = $request->input('intake');
        if ($intakes) {
            CourseIntake::where('course_id', $course->id)->delete();
            foreach ($intakes as $intake) {
                CourseIntake::create([
                    'course_id' => $course->id,
                    'intake_id' => $intake,
                ]);
            }
        }

        if ($request->hasFile('image')) {
            $course->clearMediaCollection('course_images');
            $course->addMediaFromRequest('image')->toMediaCollection('course_images');
            $title = "Added";
            $message = "Course Successfully Updated";
            $icon = "success";
            $status = true;
        }

        $store = $course->save();

        if ($store == true) {
            $title = "Updated";
            $message = "Course Successfully Updated";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $course = Course::find($id);
        $destroy = $course->delete();

        if ($destroy) {
            $title = "Deleted";
            $message = "Course Successfully Deleted";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }
}
