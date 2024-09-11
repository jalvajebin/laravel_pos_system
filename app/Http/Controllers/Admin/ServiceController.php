<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\ServiceRequest;
use App\Http\Requests\Service\UpdateRequest;
use App\Models\Country;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:service-management-read', ['only' => ['index']]);
        $this->middleware('permission:service-management-add', ['only' => ['addService']]);
        $this->middleware('permission:service-management-modify', ['only' => ['editService']]);
        $this->middleware('permission:service-management-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $searchValue = $request->search;
        $services = Service::orderBy('id', 'ASC')->get();
        // $servicesGrid = Service::when(request()->search, function ($query) {
        //     $query->where('service_name', 'like', '%' . request()->search . '%');
        // })->orderBy('id', 'DESC')->paginate(4);
        // dd($servicesGrid);
        $servicesGrid = Service::orderBy('id', 'DESC')
            ->where(function ($q) use ($searchValue) {
                if ($searchValue != "") {
                    $q->where('service_name', 'like', '%' . $searchValue . '%');
                }
            })
            ->paginate(4);
        $countries = Country::orderBy('id', 'DESC')->where('status', 1)->get();
        if ($request->ajax()) {
            $serviceHtml = view('admin.service.service-result', compact('services',))->render();
            $serviceGrid = view('admin.service.service-grid', compact('servicesGrid',))->render();
            return response()->json([
                'status' => true,
                'message' => ' result',
                'serviceHtml' => $serviceHtml,
                'serviceGrid' => $serviceGrid,
                'count' => $servicesGrid->count()
            ]);
        }
        return view('admin.service.index', compact('services', 'servicesGrid', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function addService()
    {
        $countries = Country::orderBy('id', 'DESC')->where('status', 1)->get();
        return view('admin.service.add-service', compact('countries'));
    }

    public function editService()
    {
        $country = Country::orderBy('id', 'DESC')->where('status', 1)->get();
        return view('admin.service.edit-service', compact('country'));
    }
    public function store(ServiceRequest $request)
    {
        $message = "You Have Created Successfully";
        $status = true;
        $services = new Service();
        $services->service_name = $request->input('service_name');
        $services->country_id = $request->input('country_id');
        $services->service_description = $request->input("service_description");
        $services->service_address = $request->input('service_address');
        $services->service_email = $request->input("service_email");
        $services->service_phone = $request->input("service_phone");
        $services->service_policy = $request->input("service_policy");
        $services->type = $request->input("service_type");
        $services->gender_preferences = $request->input("gender_preferences");
        $services->location = $request->location;
        $services->latitude = $request->latitude;
        $services->longitude = $request->longitude;
        $services->status = 1;
        $services->created_by = Auth::user()->id;
        $services->updated_by = Auth::user()->id;
        if ($request->hasFile('service_image')) {
            $services->addMediaFromRequest('service_image')->toMediaCollection('service_images');
        }
        $services->save();

        return response()->json([
            'status' => $status,
            'message' => $message,
            'redirect_url' => "service",
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $services = Service::findOrFail($id);
        $countries = Country::orderBy('id', 'DESC')->where('status', 1)->get();
        return view('admin.service.edit-service', compact('countries', 'services'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, $id)
    {
        $message = "you have made no changes to save";
        $status = false;

        $services = Service::findOrFail($id);
        $services->update([
            'service_name' => $request->service_name,
            'country_id' => $request->country_id,
            'service_description' => $request->service_description,
            'service_address' => $request->service_address,
            'service_email' => $request->service_email,
            'service_phone' => $request->service_phone,
            'service_policy' => $request->service_policy,
            $services->location = $request->location,
            $services->latitude = $request->latitude,
            $services->longitude = $request->longitude,
            'type' => $request->service_type,
            'gender_preferences' => $request->gender_preferences,
            // 'created_by' =>  Auth::user()->id,
            'updated_by' =>  Auth::user()->id,

        ]);
        if ($request->hasFile('service_image')) {
            $services->clearMediaCollection('service_images');
            $services->addMediaFromRequest('service_image')->toMediaCollection('service_images');
            $message = "you have successfully updated";
            $status = true;
        }

        if ($services->wasChanged()) {
            $message = "you have successfully updated";
            $status = true;
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'redirect_url' => "service",
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $services = Service::find($id);

        if ($services) {
            if ($request->hasFile('service_image')) {
                $services->clearMediaCollection('service_images');
            }
        }
        $services->delete();

        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $services = Service::findOrFail($id);
        if ($services->status == 1) {
            $services->status = 0;
        } else {
            $services->status = 1;
        }
        $services->save();
        return response()->json([
            "title" => "Added",
            "message" => "Status Successfully Changed",
            "icon" => "success",
            "status" => true,
        ]);
    }
}
