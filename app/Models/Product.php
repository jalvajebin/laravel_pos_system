<?php

namespace App\Models;

use App\Traits\HasCreatorAndUpdator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use HasFactory, SoftDeletes,  HasCreatorAndUpdator,  InteractsWithMedia;

    protected $guarded = ['created_at', 'updated_at'];

    protected $appends = ['product_image'];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')
            // ->fit(Fit::Crop, 615, 831)
            ->performOnCollections('product_image')
            ->nonQueued()
            ->optimize()
            ->quality(100)
            ->sharpen(5);
    }

    public function getProductImageAttribute()
    {
        $file = $this->getMedia('product_image')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->preview   = $file->getUrl('preview');
        }
        return $file;
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function category()
    {
        
    }
}
