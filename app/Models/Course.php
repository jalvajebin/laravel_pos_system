<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Course extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasCreatorAndUpdator, SoftDeletes;

    protected $guarded = [];
    protected $appends = [
        'course_images',
    ];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->crop('crop-center', 70, 50)
            ->performOnCollections('course_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(5);
        $this->addMediaConversion('preview')
            // ->crop('crop-center', 1793, 500)
            ->performOnCollections('course_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(7);
    }

    public function getcourseimagesAttribute()
    {
        $file = $this->getMedia('course_images')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->thumbnail = $file->getUrl('thumb');
            $file->preview   = $file->getUrl('preview');
        }
        return $file;
    }

    public function countryUniversity()
    {
        return $this->hasMany(University::class, 'country_id', 'country_id')->where('status', 1);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id')->where('status', 1)->withTrashed();
    }

    public function university()
    {
        return $this->belongsTo(University::class, 'university_id', 'id')->where('status', 1)->withTrashed();
    }

    public function multipleIntake($courseId, $intakeId)
    {
        return $this->hasMany(CourseIntake::class, 'course_id', 'id')
            ->where([['course_id', $courseId], ['intake_id', $intakeId]])->first();
    }

    public function intakes()
    {
        return $this->hasMany(CourseIntake::class, 'course_id', 'id');
    }

    public function getCreateUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    protected static function boot()
    {
        parent::boot();
        static::created(function () {
            Cache::put('courses_cache_timestamp', now());
        });

        static::updated(function () {
            Cache::put('courses_cache_timestamp', now());
        });

        static::deleted(function () {
            Cache::put('courses_cache_timestamp', now());
        });
    }
}
