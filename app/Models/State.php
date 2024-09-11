<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    public function Country()
    {
         return $this->belongsTo(Country::class, 'country_id', 'id')->where('status',1);
    }
    public function getCreateUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}

