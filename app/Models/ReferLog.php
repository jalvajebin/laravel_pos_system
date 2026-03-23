<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferLog extends Model
{
    use HasFactory, HasCreatorAndUpdator, SoftDeletes;

    protected $guarded = [];
  
    public $timestamps = false;
  
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}

