<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseIntake extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'intake_id',
    ];
}
