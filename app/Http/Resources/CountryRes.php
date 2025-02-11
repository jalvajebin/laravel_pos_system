<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CountryRes extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'current_page' => $this->resource->currentPage(),
            'data' => $this->collection->map(function ($item) {
                return [
                    'id' => $item->id,
                    'country_name' => $item->country_name,
                    'country_code' => $item->country_code,
                    'country_description' => $item->country_description,
                    'currency' => $item->currency,
                    'flag' => $item->flag_images->url ?? $item->image_url ?? "",
                    'created_at' => Carbon::parse($item->created_at)->format("Y-m-d H:i:s"),
                    'university_count' => $item->university_count_count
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
