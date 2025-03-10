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
        $query = SaleReturn::query();

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'customer_id', 'payment_status', 'payment_type', 'shipping', 'refund', 'reason', 'date'])->get();
    }

    public function headings(): array
    {
        return ['ID', 'Customer Name', 'Payment Status', 'Payment Type', 'Shipping', 'Refund', 'Reason', 'Date'];
    }

}
