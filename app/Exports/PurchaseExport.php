<?php

namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchaseExport implements FromCollection, WithHeadings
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
        $query = Purchase::query();

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'supplier_id', 'payment_status', 'payment_type', 'shipping', 'date'])->get();
    }

    public function headings(): array
    {
        return ['ID', 'Supplier Name', 'Payment Status', 'Payment Type', 'Shipping', 'Date'];
    }
}
