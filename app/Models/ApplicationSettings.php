<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ApplicationSettings extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $guarded = [];
    protected $fillable = [
        'company_name',
        'phone_no',
        'footer_text',
        'default_currency',
        'default_email',
        'default_warehouse',
        'default_customer',
        'country',
        'state',
        'city',
        'postal_code',
        'date_formate',
        'address',
    ];
    protected $appends = [
        'logo_images', 'favicon_images'
    ];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->crop('crop-center', 70, 50)
            ->performOnCollections('logo_images', 'favicon_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(5);
        $this->addMediaConversion('preview')
            ->crop('crop-center', 143, 40)
            ->performOnCollections('logo_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(7);
        $this->addMediaConversion('preview')
            ->crop('crop-center', 108, 108)
            ->performOnCollections('favicon_images')
            ->nonQueued()
            ->optimize()
            ->format('webp')
            ->quality(100)
            ->sharpen(7);
    }

    public function getLogoImagesAttribute()
    {
        $file = $this->getMedia('logo_images')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->preview   = $file->getUrl('preview');
        }
        return $file;
    }

    public function getFaviconImagesAttribute()
    {
        $file = $this->getMedia('favicon_images')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->preview   = $file->getUrl('preview');
        }
        return $file;
    }

    public function Currency()
    {
        return $this->belongsTo(Currency::class, 'default_currency', 'id')->where('status', 1);
    }
}
