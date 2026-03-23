<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Exceptions\HttpResponseException;

class CourseType extends Model
{
    use HasFactory, HasCreatorAndUpdator;

    protected $guarded = [];

    public function courses()
    {
        return $this->hasMany(Course::class, 'type');
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($courseType) {
            if ($courseType->courses()->count() > 0) {
                throw new HttpResponseException(response()->json(['success' => false, 'message' => 'Cannot delete this course type because it is associated with existing courses.']));
            }
        });

        static::updating(function ($courseType) {
            if ($courseType->isDirty('status')) {
                if ($courseType->courses()->count() > 0) {
                    throw new HttpResponseException(response()->json(['success' => false, 'message' => 'Cannot change the status of this course type because it is associated with existing courses.']));
                }
            }
        });
    }
}
