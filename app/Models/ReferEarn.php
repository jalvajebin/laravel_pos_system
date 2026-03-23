<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferEarn extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function getUser()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getBankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'user_id', 'user_id');
    }

    public function getCourse()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function getWallet()
    {
        return $this->belongsTo(Wallet::class, 'user_id', 'user_id');
    }
}
