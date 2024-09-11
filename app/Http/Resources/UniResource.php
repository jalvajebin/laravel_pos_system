<?php

namespace App\Http\Resources;

use App\Models\Favoraite;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Request as FacadesRequest;

class UniResource extends ResourceCollection
{
    public $preserveKeys = true;
    public function toArray($request): array
    {
        return [
            'current_page' => $this->resource->currentPage(),
            'data' => $this->collection->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'country_id' => $item->country_id,
                    'stream' => $item->stream,
                    'email' => $item->email,
                    'phone' => $item->phone,
                    'website' => $item->website,
                    'estd_year' => $item->estd_year,
                    'description' => $item->description,
                    'location' => $item->location,
                    // 'latitude' => $item->latitude,
                    // 'longitude' => $item->longitude,
                    'status' => $item->status,
                    'is_popular' => $item->is_popular,
                    'courses_count' => $item->courses_count,
                    'image' => $item->image->url ?? "",
                    'gallery_image' => $item->gallery_image ?? "",
                    'logo' => $item->logo->url ?? "",
                    'brochure' => $item->brochure->url ?? "",
                    'is_whishlist' => Favoraite::where('type', 'university')->where('type_id', $item->id)->first() ? 1 : 0,
                    'course_count' => $item->courses_count
                ];
            }),
            'first_page_url' => $this->resource->url(1),
            'from' => $this->resource->firstItem(),
            'last_page' => $this->resource->lastPage(),
            'last_page_url' => $this->resource->url($this->resource->lastPage()),
            'links' => [
                [
                    'url' => $this->resource->previousPageUrl(),
                    'label' => '&laquo; Previous',
                    'active' => false,
                ],
                [
                    'url' => $this->resource->nextPageUrl(),
                    'label' => 'Next &raquo;',
                    'active' => false,
                ],
            ],
            'next_page_url' => $this->resource->nextPageUrl(),
            'path' => $this->resource->url($this->resource->currentPage()),
            'per_page' => $this->resource->perPage(),
            'prev_page_url' => $this->resource->previousPageUrl(),
            'to' => $this->resource->lastItem(),
            'total' => $this->resource->total(),

        ];
    }
}
