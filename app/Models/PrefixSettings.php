<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrefixSettings extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $fillable = [
        'purchase', 
        'sales', 
        'expense', 
        'purchase_return', 
        'sales_return',
    ];
}
