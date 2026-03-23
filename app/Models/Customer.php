<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    public $fillable = ['customer_name', 'email', 'phone_number','dob','country','city','address'];

    public function sales(){
        return $this->belongsTo(Sale::class);
    }
}
