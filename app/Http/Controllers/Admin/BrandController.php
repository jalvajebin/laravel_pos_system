<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    public function index()
    {
        return view('admin.brand.index');
    }

    public function addBrand(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'icon' => isset($request->id) ? '' : 'required'
        ]);

        DB::beginTransaction();
        try {
            $brand = Brand::updateOrCreate([
                'id' => $request->id
            ], [
                'name' => $request->name,
                'updated_by' => auth()->id()
            ]);

            if ($request->hasFile('icon')) {
                $brand->clearMediaCollection('icon');
                $brand->addMediaFromRequest('icon')->toMediaCollection('icon');
                $imageDetele = public_path($brand->icon->url);
                if (is_file($imageDetele)) {
                    unlink($imageDetele);
                }
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => $request->id ? "Updated" : "Added"]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getBrandById($id)
    {
        return Brand::where('id', $id)->first();
    }

    public function  getData()
    {
        $brand = Brand::query()->orderBy('id', 'desc');

        return DataTables::of($brand)
            ->addIndexColumn()
            ->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->make(true);
    }

    public function changeStatus(Request $request)
    {
        $brand  = Brand::where("id", $request->id)->first();
        if (!isset($brand)) {
            return response()->json(['success' => false, 'message' => "Not found!"]);
        }
        $brand->status = $request->status == 1 ? 0 : 1;
        $brand->save();

        return response()->json([
            'success' => true,
            'message' => "Status Changed Successfully!"
        ]);
    }

    public function deleteBrand($id)
    {
        $brand  = Brand::where("id", $id)->first();
        if (!isset($brand)) {
            return response()->json(['success' => false, 'message' => "Not found!"]);
        }
        $brand->clearMediaCollection("icon");
        $brand->delete();
        return response()->json([
            'success' => true,
            'message' => "Deleted!"
        ]);
    }
}
