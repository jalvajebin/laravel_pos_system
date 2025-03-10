<?php

namespace App\Exports;

use App\Models\PurchaseReturn;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchaseReturnExport implements FromCollection, WithHeadings
{
    protected $paymentStatus;


    public function __construct($paymentStatus = null)
    {
        $this->paymentStatus = $paymentStatus;
    }

    
    public function collection()
    {
        $query = PurchaseReturn::query();

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'supplier_id', 'payment_status', 'payment_type', 'shipping', 'refund', 'reason', 'date'])->get();
    }

    public function headings(): array
    {
        return ['ID', 'Supplier Name', 'Payment Status', 'Payment Type', 'Shipping', 'Refund', 'Reason', 'Date'];
    }
}
