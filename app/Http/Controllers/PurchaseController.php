<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.purchase.index');
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('supplier_name', 'ASC')->where('status', 1)->get();
        $warehouses = Warehouse::orderBy('warehouse_name', 'ASC')->where('status', 1)->get();
        return view('admin.purchase.create', compact('suppliers', 'warehouses'));
    }

    public function search(Request $request)
    {
        if ($request->ajax()) {
            $output = "";
            $noData = "No Data Found";

            // Search products by warehouse name
            $products = Product::where('name', 'LIKE', '%' . $request->search . "%")->get();

            // Check if the products collection is empty
            if ($products->isEmpty()) {
                $output .= '<a href="#">
                            <li>' . $noData . '</li>
                        </a>';
            } else {
                foreach ($products as $key => $product) {
                    $output .= '<a href="#">
                                <li class="productList" id="productList" data-id="'. $product->id .'">' . $product->name . '</li>
                            </a>';
                }
            }

            // Return the output as the response
            return response($output);
        }
    }

    public function productFetch(Request $request)
    {
        if ($request->ajax()) {
            $output = "";
            $noData = "No Data Found";

            // Search products by warehouse name
            $products = Product::where('id', 'LIKE', '%' . $request->id . "%")->get();

            dd($products);

            // Check if the products collection is empty
            if ($products->isEmpty()) {
                $output .= '<a href="#">
                            <li>' . $noData . '</li>
                        </a>';
            } else {
                foreach ($products as $key => $product) {
                    $output .= '<a href="#">
                                <li class="productList" id="productList" data-id="'. $product->id .'">' . $product->name . '</li>
                            </a>';
                }
            }

            // Return the output as the response
            return response($output);
        }
    }
}
