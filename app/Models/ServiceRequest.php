<?php

namespace App\Models;

// use App\Traits\HasCreatorAndUpdator;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory, HasCreatorAndUpdator;
    // use HasCreatorAndUpdator;
    protected $fillable = [
        'sevice_id',
        'user_id',
        'country_id',
        'name',
        'email',
        'phone',
        'gender',
        'qualification',
        'description',
        'created_by',
        'updated_by',

    ];

    public function Service()
    {
         return $this->belongsTo(Service::class, 'service_id', 'id');
    }
    public function User()
    {
         return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function Country()
    {
         return $this->belongsTo(Country::class, 'country_id', 'id');
    }
    public function University()
    {
         return $this->belongsTo(University::class, 'university_id', 'id');
    }
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
