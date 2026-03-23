<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Banner extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasCreatorAndUpdator;

    protected $guarded = [];

    protected $appends = ['banner'];


    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')
            ->crop('crop-center', 70, 50)
            ->performOnCollections('banner')
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);
    }

    public function getbannerAttribute()
    {

        $file = $this->getMedia('banner')->first();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }
    // public function getCreateUser()
    // {
    //     return $this->belongsTo(User::class, 'created_by', 'id');
    // }
    // public function getUpdateUser()
    // {
    //     return $this->belongsTo(User::class, 'updated_by', 'id');
    // }
}
