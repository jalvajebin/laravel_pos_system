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
        $query = Purchase::with('supplier');

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'reference_number', 'supplier_id', 'payment_status', 'payment_type', 'shipping', 'subtotal', 'date'])->get()
        ->map(function ($purchase) {
            $totalAmount = $purchase->subtotal + $purchase->shipping;
            return [
                'id' => $purchase->id,
                'reference_number' => $purchase->reference_number,
                'supplier_name' => optional($purchase->supplier)->supplier_name ?? 'N/A',
                'payment_status' => $purchase->payment_status,
                'payment_type' => $purchase->payment_type,
                'shipping' => $purchase->shipping,
                'subtotal' => $totalAmount,
                'date' => $purchase->date,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Reference Number', 'Supplier Name', 'Payment Status', 'Payment Type', 'Shipping', 'Purchase Amount', 'Date'];
    }
}
