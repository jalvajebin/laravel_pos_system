<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class SaleController extends Controller
{

    public function generateReferenceNumber()
    {
        return 'SA-' . strtoupper(Str::random(8));
    }

    public function index()
    {

        $customers = Customer::all();

        return view('admin.sales.index', compact('customers'));
    }

    public function getData()
    {

        $sales = Sale::query()->orderBy('id', 'desc');
        return DataTables::of($sales)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('reference_number', function ($data) {
                return optional($data)->reference_number;
            })->addColumn('customer_name', function ($data) {
                return optional($data->customer)->customer_name;
            })->make(true);
    }

    public function addSale(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'name' => isset($request->id) ? '' : 'required',
            'payment_status' => 'required',
            'payment_type' => 'required',
            'subtotal' => 'required|numeric',
            'shipping' => 'required|numeric',
            'grandTotal' => 'required|numeric'
        ]);

        $productIds = $request['product_id'];
        $quantities = $request['quantity'];
        $id = $request->id;

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];

            if ($product) {
                $quantity = $quantities[$index];
                if (empty($id)) {
                    if ($product->stock == 0) {
                        return response()->json([
                            'success' => false,
                            'message' => "Product is currently Out of Stock."
                        ]);
                    }

                    if ($product->stock < $quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => "Only {$product->stock} {$product->name} are available in stock."
                        ]);
                    }
                } else {
                    $saleProduct = SaleProduct::where('sales_id', $id)
                        ->where('product_id', $productId)
                        ->first();

                    $currentQuantity =  optional($saleProduct)->quantity;

                    if ($quantity != $currentQuantity) {
                        if ($product->stock == 0) {
                            return response()->json([
                                'success' => false,
                                'message' => "Product is currently Out of Stock."
                            ]);
                        };
                        if ($product->stock < $quantity) {
                            return response()->json([
                                'success' => false,
                                'message' => "Only {$product->stock} {$product->name}  are available in  stock."
                            ]);
                        }
                    }
                }
            }
        }

        $sale = Sale::updateOrCreate([
            'id' => $request->id
        ], [
            'date' => Carbon::parse($request->date)->format("Y-m-d H:i:s"),
            'reference_number' => $this->generateReferenceNumber(),
            'customer_id' => $request->customer,
            'payment_status' => $request->payment_status,
            'payment_type' => $request->payment_type,
            'shipping' => $request->shipping,
            'subtotal' => $request->subtotal,
        ]);



        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];
            if (!isset($id)) {
                if ($product) {
                    $product->decrement('stock', $quantity);
                }

                SaleProduct::updateOrCreate([
                    'sales_id' => $sale->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
            } else {
                $saleProduct = SaleProduct::where('sales_id', $sale->id)
                    ->where('product_id', $productId)
                    ->first();

                $currentQuantity =  optional($saleProduct)->quantity;
                $updatedStock = $quantity - $currentQuantity;


                if ($quantity != $currentQuantity) {
                    $product->decrement('stock', $updatedStock);
                }


                SaleProduct::updateOrCreate([
                    'sales_id' => $sale->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
            }
        }

        $existingProductIds = SaleProduct::where('sales_id', $sale->id)->pluck('product_id')->toArray();
        $productsToDelete = array_diff($existingProductIds, $productIds);

        if (!empty($productsToDelete)) {
            SaleProduct::where('sales_id', $sale->id)
                ->whereIn('product_id', $productsToDelete)
                ->delete();
        }

        return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
    }

    public function getSalesById($id)
    {
        $sales = Sale::with('saleProducts')->findOrfail($id);
        return $sales;
    }

    public function deleteSale($id)
    {
        $sale = Sale::findOrfail($id);
        $saleProduct = SaleProduct::where('sales_id', $sale->id);
        $sale->delete();
        $saleProduct->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }
}
