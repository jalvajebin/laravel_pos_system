<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expanse extends Model
{
    use HasFactory;

    public function Warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse', 'id')->where('status', 1);
    }

    public function Category()
    {
        return $this->belongsTo(ExpansesCategory::class, 'expense_category', 'id')->where('status', 1);
    }
}
