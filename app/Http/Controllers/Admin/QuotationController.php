<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationProduct;
use App\Models\Sale;
use App\Models\SaleProduct;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class QuotationController extends Controller
{
    public function index()
    {

        $customers = Customer::all();

        return view('admin.quotation.index', compact('customers'));
    }

    public function getData()
    {

        $quotations = Quotation::query()->orderBy('id', 'desc');
        return DataTables::of($quotations)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('customer_name', function ($data) {
                return optional($data->customer)->customer_name;
            })->make(true);
    }

    public function addQuotation(Request $request)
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
                            'message' => "{$product->name} is currently Out of Stock."
                        ]);
                    }

                    if ($product->stock < $quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => "Only {$product->stock} {$product->name} are available in stock."
                        ]);
                    }
                } else {
                    $quotationProduct = QuotationProduct::where('quotation_id', $id)
                        ->where('product_id', $productId)
                        ->first();

                    $currentQuantity =  optional($quotationProduct)->quantity;


                    if ($quantity != $currentQuantity) {
                        if ($product->stock == 0) {
                            return response()->json([
                                'success' => false,
                                'message' => "{$product->name} is currently Out of Stock."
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

        $quotation = Quotation::updateOrCreate([
            'id' => $request->id
        ], [
            'date' => Carbon::parse($request->date)->format("Y-m-d H:i:s"),
            'customer_id' => $request->customer,
            'payment_status' => $request->payment_status,
            'payment_type' => $request->payment_type,
            'shipping' => $request->shipping,
            'subtotal' => $request->subtotal,
        ]);

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];

                QuotationProduct::updateOrCreate([
                    'quotation_id' => $quotation->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
        }

        $existingProductIds = QuotationProduct::where('quotation_id', $quotation->id)->pluck('product_id')->toArray();
        $productsToDelete = array_diff($existingProductIds, $productIds);

        if (!empty($productsToDelete)) {
            QuotationProduct::where('quotation_id', $quotation->id)
                ->whereIn('product_id', $productsToDelete)
                ->delete();
        }

        return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
    }

    public function getQuotationById($id)
    {
        $quotation = Quotation::with('quotationProducts')->findOrfail($id);
    
        return $quotation;
    }

    public function addQuatationSale(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'name' => isset($request->id) ? '' :'required',
            'payment_status' => 'required',
            'payment_type' => 'required',
            'subtotal' => 'required|numeric',
            'shipping' => 'required|numeric',
            'grandTotal' => 'required|numeric'
        ]);
    
        $productIds = $request['product_id'];
        $quantities = $request['quantity'];
    
        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];
    
            if ($product) {
                if ($product->stock == 0) {
                    return response()->json([
                        'success' => false,
                        'message' => "Product '{$product->name}' is Out of Stock."
                    ]);
                }
    
                if ($product->stock < $quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => "Only {$product->stock} units of '{$product->name}' are available."
                    ]);
                }
            }
        }
            $sale = Sale::create([
            'date' => Carbon::parse($request->date)->format("Y-m-d H:i:s"),
            'customer_id' => $request->customer,
            'payment_status' => $request->payment_status,
            'payment_type' => $request->payment_type,
            'shipping' => $request->shipping,
            'subtotal' => $request->subtotal,
        ]);
    
        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];
    
            if ($product) {
                $product->decrement('stock', $quantity);
            }
    
            SaleProduct::create([
                'sales_id' => $sale->id,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }

        $existingProductIds = QuotationProduct::where('quotation_id', $request->id)->pluck('product_id')->toArray();
        $productsToDelete = array_diff($existingProductIds, $productIds);

        if (!empty($productsToDelete)) {
            QuotationProduct::where('quotation_id', $request->id)
                ->whereIn('product_id', $productsToDelete)
                ->delete();
        }
    
        return response()->json(['success' => true, 'message' => "Added"]);
    }

    public function getSalesById($id)
    {
        $quotations = Quotation::with('quotationProducts')->findOrfail($id);
        return $quotations;
    }

    public function deleteQuotation($id)
    {
        $quotation = Quotation::findOrfail($id);
        $quotationProduct = QuotationProduct::where('quotation_id', $quotation->id);
        $quotation->delete();
        $quotationProduct->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }
}
