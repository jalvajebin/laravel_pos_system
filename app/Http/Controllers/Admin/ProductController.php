<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::whereStatus(1)->cursor();
        $units = Unit::whereStatus(1)->cursor();
        return view('admin.products.index', [
            'categories' => $categories,
            'units' => $units
        ]);
    }

    protected function getData()
    {
        $product = Product::query()->orderBy('id', 'desc');
        return DataTables::of($product)->addIndexColumn()
            ->editColumn('updated_by', function ($data) {
                return ucfirst(updatedBy($data->updated_by));
            })->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->make(true);
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'product_image' => isset($request->id) ? '' : 'required',
            'category' => 'required|numeric',
            'unit' => 'required|numeric',
            'price' => 'required',
            'offer_price' => 'required|lte:price',
            'stock' => 'required|numeric'
        ], [
            'offer_price.lte' => 'The offer price must be less than or equal to the price.',
        ]);

        DB::beginTransaction();
        try {
            if (!isset($request->id)) {
                $code = rand(10000, 20000);
                $productId =  'PRDT' . $code;
            }

            $product = Product::updateOrCreate([
                'id' => $request->id
            ], [
                'name' => $request->name,
                'category_id' => $request->category,
                'unit_id' => $request->unit,
                'price' => $request->price,
                'offer_price' => $request->offer_price,
                'stock' => $request->stock,
                'description' => $request->description,
                'code' => $productId ?? $request->code,
            ]);

            if ($request->hasFile('product_image')) {
                $product->addMediaFromRequest('product_image')->toMediaCollection('product_image');
                // $imageDetele = public_path($product->product_image->url);
                // if (is_file($imageDetele)) {
                // unlink($imageDetele);
                // }
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getProductById($id)
    {
        return Product::where('id', $id)->first();
    }

    public function changeStatus(Request $request)
    {
        $pro = Product::where('id', $request->id)->first();
        if (!isset($pro)) {
            return response()->json(['success' => false, 'message' => 'not found!']);
        }

        $pro->status = $request->status == 1  ? 0 : 1;
        $pro->save();
        return response()->json([
            'success' => true,
            'message' => 'Successfully Changed Status'
        ]);
    }

    public function deleteProduct($id)
    {
        $pro = Product::find($id);
        $pro->clearMediaCollection('product_image');
        $pro->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }

    public function getAllProduct()
    {
        if (request('search') != '') {
            $product =  Product::where('status', 1)->when(request('search'), function ($q) {
                $q->where("name", 'like', "%" . request('search') . "%");
            })->get();
        } else {
            $product  = collect();
        }

        return response()->json(['success' => true, 'data' => $product]);
    }

    public function productRender($product_id)
    {
        $product = Product::where('id', $product_id)->first();

        // $view = view('admin.products.prorender', [
        //     'product' => $product
        // ])->render();

        return response()->json(['success' => true, 'product' => $product]);
    }
}
