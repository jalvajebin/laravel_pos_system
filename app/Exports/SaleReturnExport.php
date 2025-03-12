<?php

namespace App\Exports;

use App\Models\SaleReturn;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class SaleReturnExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $paymentStatus;


    public function __construct($paymentStatus = null)
    {
        $this->paymentStatus = $paymentStatus;
    }

    
    public function collection()
    {
        $query = SaleReturn::with('customer');

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'customer_id', 'payment_status', 'payment_type', 'shipping', 'refund', 'reason', 'date'])->get()
        ->map(function ($sale) {
            $totalAmount = $sale->refund + $sale->shipping;
            return [
                'id' => $sale->id,
                'customer_name' => optional($sale->customer)->customer_name ?? 'N/A',
                'payment_status' => $sale->payment_status,
                'payment_type' => $sale->payment_type,
                'shipping' => $sale->shipping,
                'subtotal' => $totalAmount,
                'date' => $sale->date,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Customer Name', 'Payment Status', 'Payment Type', 'Shipping', 'Total Amount', 'Reason', 'Date'];
    }

}
