<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CountryResource;
use App\Http\Resources\CourseResource;
use App\Http\Resources\UniResource;
use App\Models\Affiliation;
use App\Models\Country;
use App\Models\Course;
use App\Models\Facility;
use App\Models\Favoraite;
use App\Models\University;
use App\Traits\ApiResponseHelper;
use Illuminate\Support\Facades\Cache;

class UniversityController extends Controller
{
    use ApiResponseHelper;
    public function getUniversity()
    {
        $perPage = request()->query('per_page', 20);
        $search = request()->search;
        $affiliations = request()->afiliations;
        $countryId = request()->country_id;
        $isPopular = request()->is_popular;

        $getTimeStamp = Cache::get('universities_cache_timestamp', now());
        $cacheKey = 'universities_' . md5(json_encode(request()->all())) . "_t{$getTimeStamp}";

        $universities = Cache::remember($cacheKey, 10080, function () use ($search, $affiliations, $countryId, $isPopular, $perPage) {
            $query = University::select([
                'universities.id',
                'universities.name',
                'universities.status',
                'universities.location',
                'universities.estd_year',
                'universities.email',
                'universities.phone',
                'universities.website',
                'universities.description',
                'universities.stream',
                'universities.country_id',
                'universities.is_popular',
            ])
                ->leftJoin('countries', 'countries.id', 'universities.country_id')
                ->withCount('courses')
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('universities.name', 'like', "%$search%")
                            ->orWhere('universities.description', 'like', "%$search%");
                    });
                })
                ->when($affiliations, function ($query) use ($affiliations) {
                    if (is_array($affiliations) && count($affiliations) > 0) {
                        $query->whereIn('universities.affiliation_id', $affiliations);
                    }
                })
                ->when($countryId, function ($query) use ($countryId) {
                    $query->where('universities.country_id', $countryId);
                })
                ->when($isPopular, function ($query) {
                    $query->where('universities.is_popular', 1);
                })
                ->where('universities.status', 1)
                ->orderBy('universities.id', 'DESC')
                ->groupBy('universities.id');

            return $query->paginate($perPage);
        });

        return $this->respondSuccess(new UniResource($universities));
    }

    public function getUniversityById($id)
    {
        $university = University::with(['courses' => function ($q) {
            $q->select("*");
        }, 'gallery', 'accommodation' => function ($q) {
            $q->where('status', 1);
        }])->where('status', 1)->where('id', $id)->first();

        if (!isset($university)) {
            return $this->respondError('University not found!');
        }

        $country = Country::select([
            'id', 'country_name', 'country_code', 'country_description', 'created_at', 'image_url'
        ])->where('status', 1)->where('id', $university->country_id)->get();

        if (json_decode($university->facility) > 0) {
            $facility = Facility::select(['title', 'icon'])->whereIn('id', json_decode($university->facility))->get()->makeHidden(['media', 'image']);
        }
        return $this->respondSuccess([
            "id" => $university->id,
            "name" => $university->name,
            "countries" => CountryResource::collection($country),
            "stream" => $university->stream,
            "email" => $university->email,
            "phone" => $university->phone,
            "website" => $university->website,
            "estd_year" => $university->estd_year,
            "description" => $university->description,
            "facility" => $facility ?? [],
            "location" => $university->location,
            "status" => $university->status,
            "is_popular" => $university->is_popular,
            'banner' => $university->image->url,
            'logo' => $university->logo->url,
            'brochure' => $university->brochure->url ?? "",
            'gallery' => $university->gallery->map(function ($data) {
                return [
                    "image" => $data->gallery_images->url ?? ""
                ];
            }),
            'accommodation' => $university->accommodation->map(function ($data) {

                $types = array();
                foreach ($data->type as $type) {
                    $types[] = [
                        'type' => ($type['type'] == "null") ? "N/A" : $type['type'],
                        'duration' => ($type['duration'] == "null") ? "N/A" : $type['duration'],
                        'fee' => ($type['fee'] == "null") ? "N/A" : $type['fee']
                    ];
                }
                return [
                    'name' => $data->name,
                    'type'  => $types,
                ];
            }),
            'is_whishlist' => Favoraite::where('type', 'university')->where('type_id', $university->id)->first() ? 1 : 0
        ]);
    }

    public function  getUniversityCourses($university_id)
    {
        $course = Course::where('university_id', $university_id)->where('status', 1)->orderBy('id', 'DESC')->paginate();
        return $this->respondSuccess(new CourseResource($course));
    }

    public function getAffliations()
    {
        $affliation = Affiliation::select(
            [
                'id',
                'name'
            ]
        )->where('status', 1)->latest()->paginate();
        return $this->respondSuccess($affliation);
    }
}
