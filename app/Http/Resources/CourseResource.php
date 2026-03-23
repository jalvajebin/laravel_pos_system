<?php

namespace App\Http\Resources;

use App\Models\Country;
use App\Models\Course;
use App\Models\CourseIntake;
use App\Models\CourseType;
use App\Models\Favoraite;
use App\Models\Stream;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CourseResource extends ResourceCollection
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
                    'country_id' => $item->country_id,
                    'university_id' => $item->university_id,
                    'name' => $item->name,
                    'stream' => Stream::where('id', $item->stream)->value('name') ?? "",
                    'type' => CourseType::where('id', $item->type)->value('name') ?? "",
                    'time' => $item->time,
                    'duration' => $item->duration,
                    'start_date' => $item->start_date,
                    'total_fee' => $item->total_fee,
                    'is_popular' => $item->is_popular,
                    'eligibility_criteria' => $item->eligibility_criteria,
                    'visa_process' => $item->visa_process,
                    'application_process' => $item->application_process,
                    'requierd_documents' => $item->requierd_documents,
                    'services' => $item->services,
                    'course_images' => $item->course_images->url ?? "",
                    'currency_code' => Country::where('id', $item->currency_id)->value('currency') ?? Country::where('id', $item->country_id)->value('currency'),
                    'university' => [
                        'id' => $item->university->id,
                        'name' => $item->university->name,
                        'country_id' => $item->university->country_id,
                        'stream' => $item->university->stream,
                        'email' => $item->university->email,
                        'phone' => $item->university->phone,
                        'website' => $item->university->website,
                        'estd_year' => $item->university->estd_year,
                        'description' => $item->university->description,
                        'location' => $item->university->location,
                        // 'latitude' => $item->university->latitude,
                        // 'longitude' => $item->university->longitude,
                        'status' => $item->university->status,
                        'is_popular' => $item->university->is_popular,
                        'courses_count' => Course::where('university_id', $item->university->id)->count(),
                        'image' => $item->university->image->url ?? "",
                        'gallery_image' => $item->university->gallery_image ?? "",
                        'logo' => $item->university->logo->url ?? "",
                        'brochure' => $item->university->brochure->url ?? "",
                    ],
                    'intake' => CourseIntake::select([
                        'course_intakes.id as course_intake_id', 'intakes.id as intake_id', 'intakes.month'
                    ])->leftJoin('intakes', 'intakes.id', 'course_intakes.intake_id')->where('course_id', $item->id)->get(),
                    'is_whishlist' => Favoraite::where('type', 'course')->where('type_id', $item->id)->exists() ? 1 : 0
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
