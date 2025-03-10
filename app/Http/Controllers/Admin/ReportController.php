<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PurchaseExport;
use App\Exports\PurchaseReturnExport;
use App\Exports\SaleReturnExport;
use App\Exports\SalesExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Sale;
use App\Models\SaleReturn;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{

    public function exportSales(Request $request)
    {
        $paymentStatus = $request->payment_status; 

        return Excel::download(new SalesExport($paymentStatus), 'sales.xlsx');
    }

    public function exportSalesReturn(Request $request)
    {
        $paymentStatus = $request->payment_status; 
        
        return Excel::download(new SaleReturnExport($paymentStatus), 'sale-return.xlsx');
    }

    public function exportPurchase(Request $request)
    {
        $paymentStatus = $request->payment_status; 
        
        return Excel::download(new PurchaseExport($paymentStatus), 'purchase.xlsx');
    }

    public function exportPurchaseReturn(Request $request)
    {
        $paymentStatus = $request->payment_status; 
        
        return Excel::download(new PurchaseReturnExport($paymentStatus), 'purchase-return.xlsx');
    }


    public function index()
    {

        $sales = Sale::count();
        $saleReturn = SaleReturn::count();
        $purchase = Purchase::count();
        $purchaseReturn = PurchaseReturn::count();


        return view('admin.reports.index', compact('sales', 'saleReturn', 'purchase', 'purchaseReturn'));
    }

    public function getSalesData(Request $request)
    {

        $sales = Sale::query()->orderBy('id', 'desc');

        if ($request->filled('payment_status')) {
            $sales->where('payment_status', $request->payment_status);
        }

        return DataTables::of($sales)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('customer_name', function ($data) {
                return optional($data->customer)->customer_name;
            })->make(true);
    }

    public function getSalesReturnData(Request $request)
    {

        $saleReturns = SaleReturn::query()->orderBy('id', 'desc');
        if ($request->filled('payment_status')) {
            $saleReturns->where('payment_status', $request->payment_status);
        }
        return DataTables::of($saleReturns)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('customer_name', function ($data) {
                return optional($data->customer)->customer_name;
            })->make(true);
    }
    public function getPurchaseData(Request $request)
    {

        $purchase = Purchase::query()->orderBy('id', 'desc');

        if ($request->filled('payment_status')) {
            $purchase->where('payment_status', $request->payment_status);
        }

        return DataTables::of($purchase)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('supplier_name', function ($data) {
                return optional($data->supplier)->supplier_name;
            })->make(true);
    }
    public function getPurchaseReturnData(Request $request)
    {

        $purchaseReturn = purchaseReturn::query()->orderBy('id', 'desc');
        if ($request->filled('payment_status')) {
            $purchaseReturn->where('payment_status', $request->payment_status);
        }
        return DataTables::of($purchaseReturn)->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })->addColumn('supplier_name', function ($data) {
                return optional($data->supplier)->supplier_name;
            })->make(true);
    }
}
