<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\University;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class AccommodationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:university-management-read', ['only' => ['index']]);
    }

    public function index()
    {
        $university = University::orderBy('id','desc')->where('status',1)->get();
        return view('admin.accommodation.index', compact('university'));
    }

    public function getData()
    {
        $acc = Accommodation::orderBy('id', 'DESC');

        return DataTables::of($acc)
            ->addIndexColumn()
            ->addColumn("university", function ($data) {
                return University::where("id", $data->university_id)->withTrashed()->first()->name ?? "";
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->editColumn('created_by', function ($data) {
                return ucfirst(createdBy($data->created_by));
            })->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->make(true);
    }

    public function addAccommodation(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:200',
                'university_id' => 'required',
            ],
            [
                'university_id.required' => 'University is required'
            ]
        );

        if ($validate->fails()) {
            return response()->json(['success' => false, 'message' => $validate->errors()], 422);
        }

        // foreach ($request->acco as $acc) {
        //     if ($acc['type'] == null || $acc['duration'] == null || $acc['fee'] == null) {
        //         return response()->json(['success' => false, 'message' => "Accommodation fields is required"]);
        //     }
        // }

        DB::beginTransaction();
        try {

            $acc = Accommodation::updateOrCreate([
                'id' => $request->id
            ], [
                'name' => $request->name,
                'type' => $request->acco,
                'university_id' => $request->university_id,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            if (isset($request->id) && !empty($request->id)) {
                $message = "You Have Successfully Updated";
            } else {
                $message = "You Have Successfully Created";
            }

            return response()->json(['success' => true, 'message' => $message]);
        } catch (Exception $e) {

            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function changeStatus(Request $request)
    {
        $acc = Accommodation::find($request->id);
        $acc->status = $request->status;
        $acc->save();
        return response()->json([
            'message' => 'status changed'
        ]);
    }

    public function getAccommodation($id)
    {
        return Accommodation::where('id', $id)->first();
    }

    public function delete($id)
    {
        $acc = Accommodation::where("id", $id)->first();
        $acc->delete();
        return response()->json([
            'message' => 'Deleted!'
        ]);
    }
}
