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
        return $query->select(['id', 'reference_number', 'customer_id', 'payment_status', 'payment_type', 'shipping', 'refund', 'reason', 'date'])->get()
        ->map(function ($saleReturn) {
            $totalAmount = $saleReturn->refund + $saleReturn->shipping;
            return [
                'id' => $saleReturn->id,
                'reference_number' => $saleReturn->reference_number,
                'customer_name' => optional($saleReturn->customer)->customer_name ?? 'N/A',
                'payment_status' => $saleReturn->payment_status,
                'payment_type' => $saleReturn->payment_type,
                'shipping' => $saleReturn->shipping,
                'refund' => $totalAmount,
                'reason' => $saleReturn->reason,
                'date' => $saleReturn->date,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Reference Number' , 'Customer Name', 'Payment Status', 'Payment Type', 'Shipping', 'Total Amount', 'Reason', 'Date'];
    }

}
