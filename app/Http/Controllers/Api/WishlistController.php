<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Resources\UniResource;
use App\Models\Country;
use App\Models\Course;
use App\Models\Favoraite;
use App\Models\Service;
use App\Models\University;
use App\Traits\ApiResponseHelper;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WishlistController extends Controller
{
    use ApiResponseHelper;
    protected $user_id;

    public function __construct()
    {
        $user = Auth::guard('api')->user();

        if (!isset($user) || empty($user)) {
            throw new HttpResponseException($this->respondError("Unauthorized", 401));
        }

        $this->user_id = $user->id;
    }

    public function getWishlist(Request $request)
    {
        switch ($request->type) {
            case "course":
                $fav = Favoraite::where('type', $request->type)->pluck('type_id');
                $course = Course::with('university')->whereIn('id', $fav)->paginate();
                $course->map(function ($data) {
                    $data->is_whishlist = 1;
                });
                $data = $this->respondSuccess(new CourseResource($course));
                break;
            case  "university":
                $fav = Favoraite::where('type', $request->type)->pluck('type_id');
                $university = University::withCount('courses')->with(['facilities'])->whereIn('id', $fav)->paginate();
                $university->map(function ($data) {
                    $data->is_whishlist = 1;
                });
                $data =  $this->respondSuccess(new UniResource($university));
                break;
            case "service":
                $fav = Favoraite::where('type', $request->type)->pluck('type_id');
                $service = Service::whereIn('id', $fav)->paginate();
                $service->getCollection()->transform(function ($data) {
                    $data->image = $data->service_images->url ?? "";
                    $data->is_whishlist = 1;
                    $data->country = Country::where('id', $data->country_id)->first()->country_name ?? "";
                    return $data;
                });
                $data =  $this->respondSuccess($service);
                break;
            default:
                $fav = Favoraite::where('type', "course")->pluck('type_id');
                $course = Course::with('university')->whereIn('id', $fav)->paginate();
                $data = $this->respondSuccess(new CourseResource($course));
                break;
        }

        return $data;
    }


    public function addWishlist(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'id' => 'required',
            'type' => 'required'
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }

        $favourite = Favoraite::where('type', $request->type)->where('type_id', $request->id)->first();
        if (isset($favourite)) {
            $wis = "removed";
            $favourite->delete();
        } else {
            $wis = "added";
            Favoraite::Create([
                'type_id' => $request->id,
                'type' => $request->type,
                'user_id' => $this->user_id
            ]);
        }

        switch ($request->type) {
            case "course":
                $data = Course::where('id', $request->id)->first();
                if (!isset($data)) {
                    break;
                }
                $this->activity([
                    'title' => 'wishlist',
                    'note' => Auth::user()->name . "$wis a $data->name course to wishlist",
                    'type' => 'api',
                    'status' => 'course'
                ]);
                break;
            case  "university":
                $data = University::where('id', $request->id)->first();

                if (!isset($data)) {
                    break;
                }
                $this->activity([
                    'title' => 'wishlist',
                    'note' => Auth::user()->name . "added a $data->name university to wishlist",
                    'type' => 'api',
                    'status' => 'university'
                ]);


            case "service":
                $data = Service::where('id', $request->id)->first();
                if (!isset($data)) {
                    break;
                }
                $this->activity([
                    'title' => 'wishlist',
                    'note' => Auth::user()->name . "added a $data->name service to wishlist",
                    'type' => 'api',
                    'status' => 'service'
                ]);
                break;
        }

        return $this->respondSuccess([], "Added to Whislist");
    }
}
