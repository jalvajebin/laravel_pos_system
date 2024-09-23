<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UnitController extends Controller
{
    public function index()
    {
        return view('admin.units.index');
    }

    public function createUnit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'short_name' => 'required'
        ]);

        try {
            DB::transaction(function () use ($request) {
                Unit::updateOrCreate([
                    'id' => $request->id
                ], [
                    'name' => $request->name,
                    'short_name' => $request->short_name,
                    'updated_by' => auth()->id()
                ]);
            });

            return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getData()
    {
        $unit = Unit::query()->orderBy('id', 'desc');

        return DataTables::of($unit)
            ->addIndexColumn()
            ->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->make(true);
    }

    public function getUnitById($id)
    {
        return Unit::where('id', $id)->first();
    }

    public function changeStatus(Request $request)
    {
        $unit = Unit::find($request->id);
        $unit->status = $request->status == 1  ? 0 : 1;
        $unit->save();
        return response()->json([
            'success' => true,
            'message' => 'Successfully Changed Status'
        ]);
    }

    public function deleteUnit($id)
    {
        $unit = Unit::find($id);
        $unit->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }
}
