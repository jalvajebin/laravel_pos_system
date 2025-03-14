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
use App\Models\ApplicationSettings;
use App\Models\SaleReturn;
use Barryvdh\DomPDF\Facade\Pdf as Pdf;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Response;


class ReportController extends Controller
{

    public function exportSales(Request $request)
    {
        $format = $request->get('format', 'excel');
        $paymentStatus = $request->payment_status;

        $sales = Sale::with('customer')->orderBy('id', 'desc');

        if (!empty($paymentStatus)) {
            $sales->where('payment_status', $paymentStatus);
        }

        $salesData = $sales->get();


        switch ($format) {
            case 'Excel':
                return Excel::download(new SalesExport($paymentStatus), 'sales.xlsx');

            case 'PDF':
                $pdf = Pdf::loadView('admin.reports.sale-report', ['salesData' => $salesData]);
                return $pdf->download('sales_data.pdf');

            case 'CSV':
                return $this->exportCsv($salesData);
            default:
                return response()->json(['error' => 'Unsupported format'], 400);
        }
    }

    public function exportCsv($salesData)
    {
        $filename = "sales_data.csv";

        ob_start();
        $handle = fopen('php://output', 'w');

        fputcsv($handle, ['ID', 'Date', 'reference_number', 'Customer Name', 'Total Amount', 'Payment Status', 'Payment Type']);

        foreach ($salesData as $sale) {
            $saleAmount = $sale->subtotal + $sale->shipping;

            fputcsv($handle, [
                $sale->id,
                $sale->date,
                $sale->reference_number,
                optional($sale->customer)->customer_name ?? 'N/A',
                $saleAmount,
                $sale->payment_status,
                $sale->payment_type
            ]);
        }

        fclose($handle);

        $csvData = ob_get_clean();

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function exportSalesReturn(Request $request)
    {
        $format = $request->get('format', 'excel');
        $paymentStatus = $request->payment_status;

        $salesReturn = SaleReturn::with('customer')->orderBy('id', 'desc');


        if (!empty($paymentStatus)) {
            $salesReturn->where('payment_status', $paymentStatus);
        }

        $salesReturnData = $salesReturn->get();

        switch ($format) {
            case 'Excel':
                return Excel::download(new SaleReturnExport($paymentStatus), 'sale-return.xlsx');

            case 'PDF':
                $pdf = Pdf::loadView('admin.reports.sale-return-report', ['salesReturnData' => $salesReturnData]);
                // dd($salesReturnData);
                return $pdf->download('sale-return_data.pdf');

            case 'CSV':
                return $this->exportSaleReturnCsv($salesReturnData);
            default:
                return response()->json(['error' => 'Unsupported format'], 400);
        }
    }

    public function exportSaleReturnCsv($salesReturnData)
    {
        $filename = "sales-return_data.csv";

        ob_start();
        $handle = fopen('php://output', 'w');

        fputcsv($handle, ['ID', 'reference_number', 'Date', 'Customer Name', 'Total Amount', 'Payment Status', 'Payment Type']);

        foreach ($salesReturnData as $saleReturn) {
            $saleReturnAmount = $saleReturn->refund + $saleReturn->shipping;

            fputcsv($handle, [
                $saleReturn->id,
                $saleReturn->date,
                $saleReturn->reference_number,
                optional($saleReturn->customer)->customer_name ?? 'N/A',
                $saleReturnAmount,
                $saleReturn->payment_status,
                $saleReturn->payment_type
            ]);
        }

        fclose($handle);

        $csvData = ob_get_clean();

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function exportPurchase(Request $request)
    {
        $format = $request->get('format', 'excel');
        $paymentStatus = $request->payment_status;

        $purchases = Purchase::with('supplier')->orderBy('id', 'desc');

        if (!empty($paymentStatus)) {
            $purchases->where('payment_status', $paymentStatus);
        }
        $purchaseData = $purchases->get();


        switch ($format) {
            case 'Excel':
                return Excel::download(new PurchaseExport($paymentStatus), 'purchase.xlsx');

            case 'PDF':
                $pdf = Pdf::loadView('admin.reports.purchase-report', ['purchaseData' => $purchaseData]);
                return $pdf->download('purchase_data.pdf');

            case 'CSV':
                return $this->exportPurchaseCsv($purchaseData);
            default:
                return response()->json(['error' => 'Unsupported format'], 400);
        };
    }

    public function exportPurchaseCsv($purchaseData)
    {
        $filename = "purchase_data.csv";

        ob_start();
        $handle = fopen('php://output', 'w');

        fputcsv($handle, ['ID', 'reference_number', 'Date', 'Customer Name', 'Total Amount', 'Payment Status', 'Payment Type']);

        foreach ($purchaseData as $purchase) {
            $purchaseAmount = $purchase->subtotal + $purchase->shipping;

            fputcsv($handle, [
                $purchase->id,
                $purchase->date,
                $purchase->reference_number,
                optional($purchase->supplier)->supplier_name ?? 'N/A',
                $purchaseAmount,
                $purchase->payment_status,
                $purchase->payment_type
            ]);
        }

        fclose($handle);

        $csvData = ob_get_clean();

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }


    public function exportPurchaseReturn(Request $request)
    {
        $format = $request->get('format', 'excel');
        $paymentStatus = $request->payment_status;

        $purchaseReturn = PurchaseReturn::with('supplier')->orderBy('id', 'desc');

        if (!empty($paymentStatus)) {
            $purchaseReturn->where('payment_status', $paymentStatus);
        }

        $purchaseReturnData = $purchaseReturn->get();


        switch ($format) {
            case 'Excel':
                return Excel::download(new PurchaseReturnExport($paymentStatus), 'purchase-return.xlsx');

            case 'PDF':
                $pdf = Pdf::loadView('admin.reports.purchase-return-report', ['purchaseReturnData' => $purchaseReturnData]);
                return $pdf->download('purchase_return_data.pdf');

            case 'CSV':
                return $this->exportPurchaseReturnCsv($purchaseReturnData);
            default:
                return response()->json(['error' => 'Unsupported format'], 400);
        };
    }

    public function exportPurchaseReturnCsv($purchaseReturnData)
    {
        $filename = "purchase-return_data.csv";

        ob_start();
        $handle = fopen('php://output', 'w');

        fputcsv($handle, ['ID', 'reference_number', 'Date', 'Supplier Name', 'Total Amount', 'Payment Status', 'Payment Type']);

        foreach ($purchaseReturnData as $purchaseReturn) {
            $purchaseReturnAmount = $purchaseReturn->refund + $purchaseReturn->shipping;

            fputcsv($handle, [
                $purchaseReturn->id,
                $purchaseReturn->date,
                $purchaseReturn->reference_number,
                optional($purchaseReturn->supplier)->supplier_name ?? 'N/A',
                $purchaseReturnAmount,
                $purchaseReturn->payment_status,
                $purchaseReturn->payment_type
            ]);
        }

        fclose($handle);

        $csvData = ob_get_clean();

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }



    public function index()
    {

        $totalSales = 0;
        $totalSaleReturns = 0;
        $totalPurchases = 0;
        $totalPurchaseReturns = 0;


        $sales = Sale::where('payment_status', "PAID")->get();
        foreach ($sales as $sale) {
            $subtotal =  $sale->subtotal;
            $shipping =  $sale->shipping;
            $grandTotal = $subtotal + $shipping;

            $totalSales += $grandTotal;
        }

        $saleReturns = SaleReturn::where('payment_status', "PAID")->get();
        foreach ($saleReturns as $saleReturn) {
            $refund =  $saleReturn->refund;
            $shipping =  $saleReturn->shipping;
            $grandTotal = $refund + $shipping;

            $totalSaleReturns += $grandTotal;
        }

        $purchases = Purchase::where('payment_status', "PAID")->get();
        foreach ($purchases as $purchase) {
            $subtotal =  $purchase->subtotal;
            $shipping =  $purchase->shipping;
            $grandTotal = $subtotal + $shipping;

            $totalPurchases += $grandTotal;
        }

        $purchaseReturns = PurchaseReturn::where('payment_status', "PAID")->get();
        foreach ($purchaseReturns as $purchaseReturn) {
            $refund =  $purchaseReturn->refund;
            $shipping =  $purchaseReturn->shipping;
            $grandTotal = $refund + $shipping;

            $totalPurchaseReturns += $grandTotal;
        }

        $application_settings = ApplicationSettings::with('Currency')->first();



        return view('admin.reports.index', compact('totalSales', 'totalSaleReturns', 'totalPurchases', 'totalPurchaseReturns', 'application_settings'));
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
            })->addColumn('reference_number', function ($data) {
                return optional($data)->reference_number;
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
            })->addColumn('reference_number', function ($data) {
                return optional($data)->reference_number;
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
            })->addColumn('reference_number', function ($data) {
                return optional($data)->reference_number;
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
            })->addColumn('reference_number', function ($data) {
                return optional($data)->reference_number;
            })->addColumn('supplier_name', function ($data) {
                return optional($data->supplier)->supplier_name;
            })->make(true);
    }
}
