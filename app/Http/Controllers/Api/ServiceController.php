<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Favoraite;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Traits\ApiResponseHelper;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    use ApiResponseHelper;

    public function serviceList()
    {
        $services = Service::select(
            [
                'id',
                'service_name',
                'country_id',
                'service_description',
                'service_address',
                'service_phone',
                'service_email',
                'status',
                'service_policy',
                'gender_preferences',
                'type',
                'created_at',
                'location',
                'latitude',
                'longitude'
            ]
        )->when(request()->search, function ($query) {
            $query->where('service_name', 'like', '%' . request()->search . '%');
        })->where('status', 1)->where(function ($query) {
            // if (isset(request()->country_id) && !empty(request()->country_id)) {
            //     $query->where('country_id', request()->country_id);
            // }
        })->orderBy('id', 'asc')->paginate();

        $services->getCollection()->transform(function ($data) {
            $data->is_whishlist = Favoraite::where('type', 'service')->where('type_id', $data->id)->first() ? 1 : 0;
            $data->image = $data->service_images->url ?? "";
            $data->country = Country::where('id', $data->country_id)->first()->country_name ?? "";
            return $data;
        });
        $services->makeHidden(['service_images', 'media']);

        return $this->respondSuccess($services);
    }

    public function getServiceDetails($id)
    {
        $service = Service::select(
            [
                'id',
                'service_name',
                'country_id',
                'service_description',
                'service_address',
                'service_phone',
                'service_email',
                'status',
                'service_policy',
                'gender_preferences',
                'type',
                'created_at',
                'location',
                'latitude',
                'longitude'
            ]
        )->where('status', 1)->where('id', $id)->first();

        if (!isset($service)) {
            return $this->respondError("Service not found!");
        }
        $service->is_whishlist = Favoraite::where('type', 'service')->where('type_id', $service->id)->first() ? 1 : 0;
        $service->image = $service->service_images->url ?? "";
        $service->country = Country::where('id', $service->country_id)->first()->country_name ?? "";
        $service->makeHidden(['service_images', 'media']);
        return $this->respondSuccess($service);
    }

    public function serviceRequest(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'service_id' => 'required',
            'country_id' => 'required',
        ]);

        if ($validate->fails()) {
            return $this->respondError($validate->errors()->first());
        }
        $user_id = Auth::guard('api')->user()->id;
        DB::beginTransaction();
        try {
            $serviceRequest = new ServiceRequest();
            $serviceRequest->service_id = $request->input("service_id");
            $serviceRequest->user_id = $user_id;
            $serviceRequest->country_id = $request->input("country_id");
            $serviceRequest->university_id = $request->input("university_id");
            $serviceRequest->name = $request->input("name");
            $serviceRequest->email = $request->input("email");
            $serviceRequest->address = $request->input("address");
            $serviceRequest->phone = $request->input('phone');
            $serviceRequest->gender = $request->input('gender');
            $serviceRequest->qualification = $request->input('qualification');
            $serviceRequest->description = $request->input('description');
            $serviceRequest->meta_data = json_encode($request->meta_data);
            $serviceRequest->save();
            DB::commit();

            sendPushNotification([
                'title' => "Service requested.",
                'body' => "We will get in touch with you shortly",
                'user_ids' => User::where("id", $user_id)->pluck('id')->toArray(),
                'type' => 'api'
            ]);

            return $this->respondSuccess(['id', $serviceRequest->id], 'Service request submitted');
        } catch (Exception $e) {
            DB::rollback();
            return $this->respondError($e->getMessage());
        }
    }
}
