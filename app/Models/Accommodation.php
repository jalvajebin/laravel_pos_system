<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Accommodation extends Model
{
    use HasFactory, SoftDeletes, HasCreatorAndUpdator;

    protected $guarded = [];

    protected $casts = ['type' => 'array'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }
}
