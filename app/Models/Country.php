<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasCreatorAndUpdator, SoftDeletes;
    use Sluggable;
    protected $guarded = [];
    protected $appends = [
        'flag_images',
    ];

    protected $fillable =
    ['country_name', 'visa_requirements_description', 'country_code', 'country_description', 'image_url'];

    public function registerMediaConversions(Media $media = null): void
    {
        // $this->addMediaConversion('thumb')
        //     ->crop('crop-center', 70, 50)
        //     ->performOnCollections('images')
        //     ->nonQueued()
        //     ->optimize()
        //     ->format('webp')
        //     ->quality(100)
        //     ->sharpen(5);
        // $this->addMediaConversion('preview')
        //     // ->crop('crop-center', 1793, 500)
        //     ->performOnCollections('flag_images')
        //     ->nonQueued()
        //     ->optimize()
        //     ->format('webp')
        //     ->quality(100)
        //     ->sharpen(7);
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'country_name'
            ]
        ];
    }
    public function getFlagImagesAttribute()
    {

        $file = $this->getMedia('flag_images')->last();

        if ($file) {

            $file->url       = $file->getUrl();
            // $file->thumbnail = $file->getUrl('thumb');
            // $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }
    public function universityCount()
    {
        return $this->hasMany(University::class, 'country_id', 'id');
    }
    public function courceCount()
    {
        return $this->hasMany(Course::class, 'country_id', 'id');
    }
    public function serviceCount()
    {
        return $this->hasMany(Service::class, 'country_id', 'id');
    }
    public function getCreateUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
    public function stateDelete()
    {
        return $this->hasMany(State::class, 'country_id', 'id');
    }
}
