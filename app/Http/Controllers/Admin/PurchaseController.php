<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseProduct;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Str;



class PurchaseController extends Controller
{

    public function generateReferenceNumber()
    {
        return 'PU-' . strtoupper(Str::random(8));
    }
    public function index()
    {

        $suppliers = Supplier::all();

        return view('admin.purchase.index', compact('suppliers'));
    }

    public function getData()
    {

        $purchases = Purchase::query()->orderBy('id', 'desc');

        return DataTables::of($purchases)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })
            ->addColumn('supplier_name', function ($data) {
                return optional($data->supplier)->supplier_name; 
            })
            ->make(true);
    }

    public function addPurchase(Request $request)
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


        $purchase = Purchase::updateOrCreate([
            'id' => $request->id
        ], [
            'date' => Carbon::parse($request->date)->format("Y-m-d H:i:s"),
            'reference_number' => $this->generateReferenceNumber(),
            'supplier_id' => $request->supplier,
            'payment_status' => $request->payment_status,
            'payment_type' => $request->payment_type,
            'shipping' => $request->shipping,
            'subtotal' => $request->subtotal,
        ]);

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $quantities[$index];
            // dd($quantity);

            if (!isset($id)) {
                if ($product) {
                    $product->increment('stock', $quantity);
                }

                PurchaseProduct::updateOrCreate([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
            } else {
                $purchaseProduct = PurchaseProduct::where('purchase_id', $purchase->id)
                    ->where('product_id', $productId)
                    ->first();

                $currentQuantity =  optional($purchaseProduct)->quantity;
                $updatedStock = $quantity - $currentQuantity;
               

                if ($quantity != $currentQuantity) {
                    $product->increment('stock', $updatedStock);
                }


                PurchaseProduct::updateOrCreate([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
            }
        }

        $existingProductIds = PurchaseProduct::where('purchase_id', $purchase->id)->pluck('product_id')->toArray();
        $productsToDelete = array_diff($existingProductIds, $productIds);

        if (!empty($productsToDelete)) {
            PurchaseProduct::where('purchase_id', $purchase->id)
                ->whereIn('product_id', $productsToDelete)
                ->delete();
        }

        return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
    }

    public function getPurchaseById($id)
    {
        $purchase = Purchase::with('purchaseProducts')->findOrfail($id);
        return $purchase;
    }

    public function deletePurchase($id)
    {
        $purchase = Purchase::findOrfail($id);
        $purchaseProduct = PurchaseProduct::where('purchase_id', $purchase->id);
        $purchase->delete();
        $purchaseProduct->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }
}
