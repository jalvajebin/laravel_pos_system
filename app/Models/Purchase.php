<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{

    const status = [
        1 => 'Application Processed',
        2 => 'Offer Letter Initiated',
        3 => 'Interview Conducted',
        4 => 'University Confirmation',
        5 => 'Visa Processed',
        6 => 'Successful Journey'
    ];
    
    use HasFactory;
    protected $guarded = [];

    public function purchaseProducts() {
        return $this->hasMany(PurchaseProduct::class, 'purchase_id', 'id')->with('product');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

}
