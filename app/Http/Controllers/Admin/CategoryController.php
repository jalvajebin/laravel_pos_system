<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.index');
    }

    public function getData()
    {
        $category = Category::orderBy('id', 'desc');
        return DataTables::of($category)
            ->addIndexColumn()
            ->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->make(true);
    }

    public function addCategory(Request $request)
    {

        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);

        DB::beginTransaction();

        try {
            Category::updateOrCreate(
                ['id' => $request->id],
                ['name' => $request->name, 'description' => $request->description, 'updated_by' => auth()->id()]
            );

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Category updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function getCatById($id)
    {
        return Category::where('id', $id)->first();
    }

    public function deleteCat($id)
    {
        $category =  Category::where('id', $id)->first();
        $category->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }

    public function changeStatus(Request $request)
    {
        $category = Category::find($request->id);
        $category->status = $request->status;
        $category->save();
        return response()->json([
            'success' => true,
            'message' => 'Successfully Changed Status'
        ]);
    }
}
