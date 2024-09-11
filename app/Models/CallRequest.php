<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CallRequest extends Model
{
    use HasFactory , SoftDeletes, HasCreatorAndUpdator;

    CONST call_request = [
        1 => 'Requested',
        2 => 'Completed'
    ];

    protected $guarded = [];

    public function course()
    {
        return $this->belongsTo(Course::class, 'type_id', 'id');
    }

    public function University()
    {
        return $this->belongsTo(University::class, 'type_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

}
