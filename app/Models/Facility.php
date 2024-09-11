<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Facility extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $guarded = [];

    protected $appends = ['image'];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')
            // ->fit(Fit::Crop, 484, 574)
            ->performOnCollections('image')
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
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }
}
