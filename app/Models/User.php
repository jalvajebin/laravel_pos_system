<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    use HasRoles;
    const status = [
        1 => 'active',
        2 => 'not-registered'
    ];

    const gender = [
        1 => 'Male',
        2 => 'Female',
        3 => 'Unisex'
    ];

    const marital_status = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'status',
        'image',
        'is_login',
        'highest_qualification',
        'preferred_course',
        'referred_by',
        'is_admin'
    ];
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    // public function guardName()
    // {
    //     return 'api';
    // }
    public function getCreateUser()
    {
        return $this->belongsTo(self::class, 'created_by', 'id');
    }

    public function getUpdateUser()
    {
        return $this->belongsTo(self::class, 'updated_by', 'id');
    }

    public function country()
    {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    public function state()
    {
        return $this->hasOne(State::class, 'id', 'state_id');
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'user_id', 'id');
    }
    public function userRole()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }
    public function getBankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'id', 'user_id');
    }

    public function notification()
    {
        return $this->hasMany(Notification::class,'user_id','id');
    }

}
