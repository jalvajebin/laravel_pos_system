<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Milon\Barcode\DNS1D;

class BarcodeController extends Controller
{
    
    public function getBarcodeData(Request $request)
    {
        $productIds = $request->id ?? [];
        $quantities = $request->quantity ?? [];
        $products = Product::whereIn('id', $productIds)->get();
        $products = $products->sortBy(function ($product) use ($productIds) {
            return array_search($product->id, $productIds);
        })->values();
        $barcode = new DNS1D();
        $barcodeData = [];
        foreach ($products as $key => $product) {
            $quantity = $quantities[$key] ?? 10;
            $barcodeHTML = $barcode->getBarcodeHTML("https://google.com", 'C128', 0.5, 40);
            $barcodeData[] = [
                'product' => $product,
                'barcodeHTML' => $barcodeHTML,
                'quantity' => $quantity
            ];
        }
        $show_product = $request->has('show_product');
        $show_price = $request->has('show_price');
        return view('admin.products.barcode', compact('barcodeData', 'show_product', 'show_price'))->render();
    }


    public function index()
    {
        return view('admin.barcode.index');
    }
}
