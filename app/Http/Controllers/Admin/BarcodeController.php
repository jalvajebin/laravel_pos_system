<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Milon\Barcode\DNS1D;

class BarcodeController extends Controller
{
    public function getBarcodeData($product_id)
    {
        $product = Product::where('id', $product_id)->first();
        $barcode = new DNS1D();
        $barcodeHTML = $barcode->getBarcodeHTML("https://google.com", 'C128', 0.5, 40);
        $count = $request->count ?? 10;
        $show_product = request('show_product', false);
        $show_price = request('show_price', false);
        return view('admin.products.barcode', compact('barcodeHTML', 'count', 'product', 'show_product', 'show_price'))->render();
    }

    public function index()
    {
        return view('admin.barcode.index');
    }
}
