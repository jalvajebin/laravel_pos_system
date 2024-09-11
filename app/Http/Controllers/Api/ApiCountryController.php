<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CountryRes;
use App\Http\Resources\StateResouce;
use App\Models\Country;
use App\Models\Qualification;
use App\Models\State;
use App\Traits\ApiResponseHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ApiCountryController extends Controller
{
    use ApiResponseHelper;
    public function getCountries()
    {
        $perPage = request()->query('per_page', 20);
        $countries = Country::withCount(['universityCount'])->where("status", 1)->where(function ($query) {
            $query->where('country_name', 'like', '%' . request()->search . '%');
            $query->orWhere('country_description', 'like', '%' . request()->search . '%');
        });

        $countries = (request()->is_popular && !empty(request()->is_popular)) ? $countries->where('is_popular', 1)->orderBy('updated_at', 'DESC')->paginate($perPage) : $countries->paginate((int)$perPage);
        return $this->respondSuccess(new CountryRes($countries));
    }


    public function qualifications()
    {
        $qualification = Qualification::select(['id', 'name'])->get();

        return $this->respondSuccess($qualification);
    }
    public function getState(Request $request)
    {

        // $response = Http::get('https://restcountries.com/v3.1/all');
        // $countries = $response->json();


        // $popularCountries = [];
        // foreach ($countries as $country) {
        //     $countryData = [
        //         'country_code' => $country['cca2'] ?? '',
        //         'currency' => (isset($country['currencies']) && count($country['currencies']) > 0) ?  array_keys($country['currencies'])[0] : '',
        //         'country_name' => $country['name']['common'] ?? '',
        //         // 'image_url' => 'https://restcountries.com/data/' . $country['cca2'] . '.svg'
        //         'image_url' => $country['flags']['png']
        //     ];
        //     $popularCountries[] = $countryData;
        // }

        // return $popularCountries;

        $perPage = $request->query('per_page', 20);
        $states = State::where(function ($q) {

            if (isset(request()->country_id)) {
                $q->where('country_id', request()->country_id);
            }
        })->paginate((int)$perPage);
        return $this->respondSuccess(new StateResouce($states));
    }

    public function getCities()
    {
        $state = request()->state;
        $token = Cache::get('cityAccessToken');
        $get_cities = Http::withHeaders([
            "Authorization" => "Bearer $token",
            "Accept" => "application/json"
        ])->get("https://www.universal-tutorial.com/api/cities/$state");

        $result = $get_cities->json();
        if (isset($result['error']) && $result['error']['name'] == "TokenExpiredError" || isset($result['error']) && $result['error']['name'] == "JsonWebTokenError") {
            Cache::forget('cityAccessToken');
            $res = Http::withHeaders([
                "Accept" => "application/json",
                "api-token" => "12K1w8z7keB-Mp46UcR8jqWP4SbOtQM6I-1j_RfB4nxWxjCoLLwdcCg_QYs5yP0UdZw",
                "user-email" => "gokul@veuz.in"
            ])->get('https://www.universal-tutorial.com/api/getaccesstoken');

            $accessToken = $res->json()['auth_token'];
            $token = Cache::put('cityAccessToken', $accessToken, Carbon::now()->addMonths(6));
            $this->getCities();
        }


        return $this->respondSuccess(json_decode($get_cities));
    }
}
