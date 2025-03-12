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
        $query = PurchaseReturn::with('supplier');

        if (!empty($this->paymentStatus)) {
            $query->where('payment_status', $this->paymentStatus);
        }
        return $query->select(['id', 'reference_number', 'supplier_id', 'payment_status', 'payment_type', 'shipping', 'refund', 'reason', 'date'])->get()
            ->map(function ($purchaseReturn) {
                $totalAmount = $purchaseReturn->refund + $purchaseReturn->shipping;
                return [
                    'id' => $purchaseReturn->id,
                    'reference_number' => $purchaseReturn->reference_number,
                    'supplier_name' => optional($purchaseReturn->supplier)->supplier_name ?? 'N/A',
                    'payment_status' => $purchaseReturn->payment_status,
                    'payment_type' => $purchaseReturn->payment_type,
                    'shipping' => $purchaseReturn->shipping,
                    'reason' => $purchaseReturn->reason,
                    'refund' => $totalAmount,
                    'date' => $purchaseReturn->date,
                ];
            });;
    }

    public function headings(): array
    {
        return ['ID', 'Reference Number', 'Supplier Name', 'Payment Status', 'Payment Type', 'Shipping',  'Reason', 'Total Amount' ,'Date'];
    }
}
