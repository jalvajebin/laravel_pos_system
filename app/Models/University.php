<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class University extends Model implements HasMedia
{
    use HasFactory, HasCreatorAndUpdator, SoftDeletes, InteractsWithMedia;

    protected $guarded = [];

    protected $appends = ['image', 'gallery_image', 'logo', 'brochure'];

    public function facilities()
    {
        return $this->hasMany(Facility::class, 'university_id', 'id',);
    }

    public function accommodation()
    {
        return $this->hasMany(Accommodation::class, 'university_id', 'id');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')
            ->crop('crop-center', 866, 494)
            ->performOnCollections('image')
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);

        $this->addMediaConversion('logo_preview')
            //    ->crop('crop-center', 70, 50)
            ->performOnCollections('logo')
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);


        $this->addMediaConversion('thumb')
            ->crop('crop-center', 70, 50)
            // ->crop(5, 856, 417)
            // ->width(856)
            // ->width(417)
            ->keepOriginalImageFormat()
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);

        $this->addMediaConversion('pdf')
            ->performOnCollections('brochure')
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);
    }

    public function getImageAttribute()
    {
        $file = $this->getMedia('image')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->thumb   = $file->getUrl('thumb');
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }

    public function getGalleryImageAttribute()
    {
        $files = $this->getMedia('gallery_image')->last();
        if ($files) {
            $files->url       = $files->getUrl();
            $files->preview   = $files->getUrl('gallery_image_preview');
        }

        return $files;
    }

    public function getBrochureAttribute()
    {
        $files = $this->getMedia('brochure')->last();
        if ($files) {
            $files->url       = $files->getUrl();
        }

        return $files;
    }


    public function getLogoAttribute()
    {
        $files = $this->getMedia('logo')->last();
        if ($files) {
            $files->url       = $files->getUrl();
            $files->preview   = $files->getUrl('logo_preview');
        }

        return $files;
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'university_id', 'id');
    }

    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'university_id', 'id');
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($deletion) {
            $deletion->facilities()->delete();
            $deletion->accommodation()->delete();
        });

        static::created(function () {
            Cache::put('universities_cache_timestamp', now());
        });

        static::updated(function () {
            Cache::put('universities_cache_timestamp', now());
        });

        static::deleted(function () {
            Cache::put('universities_cache_timestamp', now());
        });
    }

    public function countryName($country_id)
    {
        return Country::where('id', $country_id)->first()->country_name ?? "";
    }
}
