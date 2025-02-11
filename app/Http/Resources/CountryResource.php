<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'country_name' => $this->country_name,
            'country_code' => $this->country_code,
            'country_description' => $this->country_description,
            'flag' => $this->flag_images->url ?? $this->image_url,
            'created_at' => Carbon::parse($this->created_at)->format("Y-m-d H:i:s")
        ];
    }
}
