<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class SalesExport implements FromCollection, WithHeadings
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
        $query = Sale::with('customer');

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'reference_number', 'customer_id', 'payment_status', 'payment_type', 'shipping', 'subtotal', 'date'])->get()
        ->map(function ($sale) {
            $totalAmount = $sale->subtotal + $sale->shipping;
            return [
                'id' => $sale->id,
                'customer_name' => optional($sale->customer)->customer_name ?? 'N/A',
                'reference_number' => $sale->reference_number,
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
        return ['ID', 'Reference Number', 'Customer Name', 'Payment Status', 'Payment Type', 'Shipping', 'Total Amount', 'Date'];
    }
}
