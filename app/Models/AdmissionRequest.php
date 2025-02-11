<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionRequest extends Model
{
    use HasFactory, HasCreatorAndUpdator;

    const status = [
        1 => 'Application Processed',
        2 => 'Offer Letter Initiated',
        3 => 'Interview Conducted',
        4 => 'University Confirmation',
        5 => 'Visa Processed',
        6 => 'Successful Journey'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id')->withTrashed();
    }

    public function intakeMonth()
    {
        return $this->belongsTo(Intake::class, 'intake_month', 'id');
    }
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
