<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    use HasFactory;
    use HasFactory;
    protected $guarded = [];

    public function purchaseReturnProducts() {
        return $this->hasMany(PurchaseReturnProduct::class, 'purchase_return_id', 'id')->with('product');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
