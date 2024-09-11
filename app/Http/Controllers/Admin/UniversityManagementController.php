<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UniversityRequest;
use App\Models\Affiliation;
use App\Models\Country;
use App\Models\Facility;
use App\Models\University;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UniversityManagementController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:university-management-read', ['only' => ['index']]);
    }
    public function index()
    {
        $countries = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        $affiliations = Affiliation::orderBy('id', 'DESC')->where('status', 1)->get();
        $facility = Facility::get();
        $universities = University::when(request()->search, function ($query) {
            $query->where('name', 'like', '%' . request()->search . '%');
        })->withCount('courses')->orderBy('id', 'desc')->paginate(9);
        return view('admin.university.index', compact('countries', 'affiliations', 'facility', 'universities'));
    }

    public function getData()
    {
        $university = University::orderBy('id', 'desc');
        return DataTables::of($university)
            ->addIndexColumn()
            ->addColumn('banner_image', function ($data) {
                return $data->image->url ?? '';
            })->addColumn('thumb', function ($data) {
                return $data->image->thumb ?? '';
            })->editColumn('created_by', function ($data) {
                return ucfirst(createdBy($data->created_by));
            })->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->make(true);
    }

    public function addUniversity(UniversityRequest $request)
    {
        DB::beginTransaction();
        try {
            $university = University::updateOrCreate([
                'id' => $request->university_id
            ], [
                "name" => $request->name,
                // "stream" => $request->stream,
                "location" => $request->location,
                'country_id' => $request->country_id,
                'affiliation_id' => $request->affiliation_id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'estd_year' => $request->est_year,
                "email" => $request->email,
                "phone" => $request->phone,
                "website" => $request->website,
                'description' => $request->description,
                'facility' => json_encode($request->facility),
                'is_popular' => $request->popular,
                'updated_by' => Auth::user()->id
            ]);

            if ($request->hasFile('logo')) {
                $university->clearMediaCollection('logo');
                $university->addMediaFromRequest('logo')->toMediaCollection('logo');
            }

            if ($request->hasFile('image')) {
                $university->clearMediaCollection('image');
                $university->addMediaFromRequest('image')->toMediaCollection('image');
            }

            if ($request->hasFile('brochure')) {
                $university->clearMediaCollection('brochure');
                $university->addMediaFromRequest('brochure')->toMediaCollection('brochure');
            }

            $images = $request->file('gallery_image');
            if ($images) {
                foreach ($images as $image) {
                    $university->addMedia($image)->toMediaCollection('gallery_image');
                }
            }

            if (isset($request->university_id)) {
                $message = "You Have Successfully Updated";
            } else {
                $message = "You Have Successfully Created University";
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => $message]);
        } catch (Exception $e) {

            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getUniversityById($id)
    {
        $university =  University::with('facilities')->where('id', $id)->first();

        return $university;
    }

    public function deleteUniversity($id)
    {
        $uni = University::where('id', $id)->first();
        $uni->clearMediaCollection('gallery_image');
        $uni->clearMediaCollection('image');
        $uni->gallery()->delete();
        $uni->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }

    public function changeStatus(Request $request)
    {
        $uni = University::find($request->id);
        $uni->status = $request->status;
        $uni->save();
        return response()->json([
            'message' => 'Successfully Changed Status'
        ]);
    }
}
