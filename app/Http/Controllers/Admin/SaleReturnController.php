<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SaleReturn;
use App\Models\SaleReturnProduct;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class SaleReturnController extends Controller
{

    public function generateReferenceNumber()
    {
        return 'SR-' . strtoupper(Str::random(8));
    }

    public function index()
    {

        $customers = Customer::all();

        return view('admin.sale-returns.index', compact('customers'));
    }

    public function getData()
    {

        $saleReturns = SaleReturn::query()->orderBy('id', 'desc');
        return DataTables::of($saleReturns)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('customer_name', function ($data) {
                return optional($data->customer)->customer_name; 
            })->make(true);
    }

    public function addSaleReturn(Request $request) 
    {
        $request->validate([
            'date' => 'required',
            'name' => isset($request->id) ? '' : 'required',
            'payment_status' => 'required',
            'payment_type' => 'required',
            'refund' =>  'required|numeric',
            'shipping' => 'required|numeric',
            'grandTotal' => 'required|numeric',
            'reason' => 'required|string'
        ]);

        $productIds = $request['product_id'];
        $quantities = $request['quantity'];
        $id = $request->id;


        $saleReturn = SaleReturn::updateOrCreate([
            'id' => $request->id
        ], [
            'date' => Carbon::parse($request->date)->format("Y-m-d H:i:s"),
            'reference_number' => $this->generateReferenceNumber(),
            'customer_id' => $request->customer,
            'payment_status' => $request->payment_status,
            'payment_type' => $request->payment_type,
            'shipping' => $request->shipping,
            'refund' => $request->refund,
            'reason' => $request->reason,


        ]);   

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];

        if (!isset($id)) {
            if ($product) {
                $product->increment('stock', $quantity);
            }

            SaleReturnProduct::updateOrCreate([
                'sale_return_id' => $saleReturn->id,
                'product_id' => $productId
            ], [
                'quantity' => $quantity
            ]);
        } else {
            $saleReturnProduct = SaleReturnProduct::where('sale_return_id', $saleReturn->id)
                ->where('product_id', $productId)
                ->first();

            $currentQuantity =  optional($saleReturnProduct)->quantity;
            $updatedStock = $quantity - $currentQuantity;


            if ( $quantity != $currentQuantity) {
                $product->increment('stock', $updatedStock);
            }

            SaleReturnProduct::updateOrCreate([
                'sale_return_id' => $saleReturn->id,
                'product_id' => $productId
            ], [
                'quantity' => $quantity
            ]);
        }
    }

        $saleReturnId = SaleReturn::latest()->first()->id;
       
        $existingProductIds = SaleReturnProduct::where('sale_return_id', $saleReturnId)->pluck('product_id')->toArray();

        $productsToDelete = array_diff($existingProductIds, $productIds);

        SaleReturnProduct::where('sale_return_id', $saleReturnId)
        ->whereIn('product_id', $productsToDelete)
        ->delete();

       

        return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
    }

    public function getSaleReturnById($id)
    {
        $saleReturns = SaleReturn::with('saleReturnProducts')->findOrfail($id);
        return $saleReturns;
    }

    public function deleteSaleReturn($id)
    {
        $saleReturn = SaleReturn::findOrfail($id);
        $saleReturnProduct = SaleReturnProduct::where('sale_return_id', $saleReturn->id);
        $saleReturn->delete();
        $saleReturnProduct->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    } 
}
