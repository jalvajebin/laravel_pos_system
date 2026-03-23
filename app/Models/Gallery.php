<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Gallery extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    protected $guarded = [];
    protected $appends = [
        'gallery_images',
    ];
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->crop('crop-center', 196, 130)
            ->performOnCollections('gallery_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(5);

        // $this->addMediaConversion('preview')
        //     ->crop('crop-center', 416, 335)
        //     ->performOnCollections('gallery_images')
        //     ->nonQueued()
        //     ->optimize()
        //     ->format('webp')
        //     ->quality(100)
        //     ->sharpen(5);
    }
    public function getgalleryImagesAttribute()
    {

        $file = $this->getMedia('gallery_images')->last();

        if ($file) {

            $file->url       = $file->getUrl();

            $file->thumbnail   = $file->getUrl('thumb');
            // $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }
    public function  universityList()
    {
        return $this->belongsTo(University::class, 'university_id', 'id');
    }
    public function getCreateUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    // public function getUpdateUser()
    // {
    //     return $this->belongsTo(User::class, 'updated_by', 'id');
    // }
}
