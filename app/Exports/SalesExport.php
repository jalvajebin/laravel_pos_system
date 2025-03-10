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
        $query = Sale::query();

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'customer_id', 'payment_status', 'payment_type', 'shipping', 'subtotal', 'date'])->get();
    }

    public function headings(): array
    {
        return ['ID', 'Customer Name', 'Payment Status', 'Payment Type', 'Shipping', 'SubTotal', 'Date'];
    }
}
