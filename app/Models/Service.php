<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Service extends Model implements HasMedia
{
    use Sluggable;
    use HasFactory;
    use SoftDeletes;
    use InteractsWithMedia;
    use HasCreatorAndUpdator;
    protected $appends = [
        'service_images',
    ];

    protected $casts = [
        'gender_preferences' => 'array'
    ];

    protected $fillable = [
        'service_name',
        'slug',
        'country_id',
        'service_description',
        'service_address',
        'service_email',
        'status',
        'service_policy',
        'gender_preferences',
        'type',
        'created_by',
        'updated_by',

    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'service_name'
            ]
        ];
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->crop('crop-center', 70, 50)
            ->performOnCollections('service_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(5);
        $this->addMediaConversion('preview')
            // ->crop('crop-center', 1793, 500)
            ->performOnCollections('service_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(7);
    }

    public function getserviceImagesAttribute()
    {

        $file = $this->getMedia('service_images')->last();
        if ($file) {

            $file->url       = $file->getUrl();
            $file->thumbnail = $file->getUrl('thumb');
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }

    public function Country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
    public function getCreateUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function getUpdateUser()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
