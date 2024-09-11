<?php

namespace App\Http\Controllers;

use App\Models\CourseType;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CourseTypeController extends Controller
{
    public function index()
    {
        return view('admin.course-type.index');
    }

    public function getData()
    {
        $type = CourseType::orderBy('id', 'DESC');

        return DataTables::of($type)
            ->addIndexColumn()
            ->editColumn('created_by', function ($data) {
                return ucfirst(createdBy($data->created_by));
            })->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->make(true);
    }

    public function addCourseType(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        DB::beginTransaction();
        try {
            CourseType::updateOrCreate([
                'id' => $request->id
            ], [
                'name' => $request->name,
                'updated_by' => auth()->user()->id
            ]);
            DB::commit();
            return response()->json(['success' => true, 'message' => (isset($request->id) ? "Updated" : "Added")]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getCoureType($id)
    {
        return CourseType::where('id', $id)->first();
    }

    public function delete($id)
    {
        $course_type = CourseType::where('id', $id)->first();
        $course_type->delete();
        return response()->json(['success' => true, 'message' => 'deleted']);
    }

    public function changeStatus(Request $request)
    {
        $course = CourseType::find($request->id);
        $course->status = $request->status;
        $course->save();
        return response()->json([
            'success' => true,
            'message' => 'Successfully Changed Status'
        ]);
    }
}
