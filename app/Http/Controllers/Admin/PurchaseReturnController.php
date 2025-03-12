<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnProduct;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;


class PurchaseReturnController extends Controller
{

    public function generateReferenceNumber()
    {
        return 'SA-' . strtoupper(Str::random(8));
    }
    public function index()
    {
        $suppliers = Supplier::all();

        return view('admin.purchase-return.index', compact('suppliers'));
    }

    public function getData()
    {

        $purchaseReturns = purchaseReturn::query()->orderBy('id', 'desc');

        return DataTables::of($purchaseReturns)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })
            ->addColumn('supplier_name', function ($data) {
                return optional($data->supplier)->supplier_name;
            })
            ->make(true);
    }

    public function addPurchaseReturn(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'name' => isset($request->id) ? '' : 'required',
            'payment_status' => 'required',
            'payment_type' => 'required',
            'refund' => 'required|numeric',
            'shipping' => 'required|numeric',
            'grandTotal' => 'required|numeric',
            'reason' => 'required|string'
        ]);

        // dd($request->all());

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
                    $purchaseReturnProduct = PurchaseReturnProduct::where('purchase_return_id', $id)
                        ->where('product_id', $productId)
                        ->first();

                    $currentQuantity =  optional($purchaseReturnProduct)->quantity;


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
                                'message' => "Only {$product->stock} {$product->name} are available in stock."
                            ]);
                        }
                    }
                }
            }
        }
       
        $purchaseReturn = PurchaseReturn::updateOrCreate([
            'id' => $request->id
        ], [
            'date' => Carbon::parse($request->date)->format("Y-m-d H:i:s"),
            'reference_number' => $this->generateReferenceNumber(),
            'supplier_id' => $request->supplier,
            'payment_status' => $request->payment_status,
            'payment_type' => $request->payment_type,
            'shipping' => $request->shipping,
            'refund' => $request->refund,
            'reason' => $request->reason,

        ]);

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);

            if (!isset($id)) {
                if ($product) {
                    $product->decrement('stock', $quantity);
                }

                PurchaseReturnProduct::updateOrCreate([
                    'purchase_return_id' => $purchaseReturn->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
            } else {
                $purchaseReturnProduct = PurchaseReturnProduct::where('purchase_return_id', $purchaseReturn->id)
                    ->where('product_id', $productId)
                    ->first();

                $currentQuantity =  optional($purchaseReturnProduct)->quantity;
                $updatedStock = $quantity - $currentQuantity;


                if ($quantity != $currentQuantity) {
                    $product->decrement('stock', $updatedStock);
                }


                PurchaseReturnProduct::updateOrCreate([
                    'purchase_return_id' => $purchaseReturn->id,
                    'product_id' => $productId
                ], [
                    'quantity' => $quantity
                ]);
            }
        }

        $existingProductIds = PurchaseReturnProduct::where('purchase_return_id', $purchaseReturn->id)->pluck('product_id')->toArray();
        $productsToDelete = array_diff($existingProductIds, $productIds);

        if (!empty($productsToDelete)) {
            PurchaseReturnProduct::where('purchase_id', $purchaseReturn->id)
                ->whereIn('product_id', $productsToDelete)
                ->delete();
        }

        return response()->json(['success' => true, 'message' => isset($request->id) ? "Updated" : "Added"]);
    }

    public function getPurchaseReturnById($id)
    {
        $purchaseReturn = PurchaseReturn::with('purchaseReturnProducts')->findOrfail($id);
        return $purchaseReturn;
    }

    public function deletePurchaseReturn($id)
    {
        $purchaseReturn = PurchaseReturn::findOrfail($id);
        $purchaseReturnProduct = PurchaseReturnProduct::where('purchase_return_id', $purchaseReturn->id);
        $purchaseReturn->delete();
        $purchaseReturnProduct->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!'
        ]);
    }
}
