<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Brand extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, HasCreatorAndUpdator, InteractsWithMedia;

    protected $guarded = [];

    protected $appends = ['icon'];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')
            ->crop('crop-center', 70, 50)
            ->performOnCollections('icon')
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);
    }

    public function getIconAttribute()
    {
        $file = $this->getMedia('icon')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->preview   = $file->getUrl('preview');
        }
        return $file;
    }
}
