<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    use HasFactory, HasCreatorAndUpdator;
    
    public function getCreateUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
