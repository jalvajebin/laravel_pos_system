<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UniversityResource extends JsonResource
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
            "id" => $this->id,
            "name" => $this->name,
            "country_id" => $this->country_id,
            "stream" => $this->stream,
            "email" => $this->email,
            "phone" => $this->phone,
            "website" => $this->website,
            "estd_year" => $this->estd_year,
            "description" => $this->description,
            "facility" => $this->facility,
            "location" => $this->location,
            "status" => $this->status,
            "is_popular" => $this->is_popular,
            'banner' => $this->image->url,
            'logo' => $this->logo->url,
            'brochure' => $this->brochure->url
        ];
    }
}
