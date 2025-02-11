<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CountryRequest;
use App\Http\Requests\EditCountryRequest;
use App\Models\Country;
use App\Models\University;
use Illuminate\Support\Facades\Auth;

class CountryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:country-management-read', ['only' => ['index']]);
        $this->middleware('permission:country-management-add', ['only' => ['store']]);
        $this->middleware('permission:country-management-modify', ['only' => ['editCountryIndex']]);
        $this->middleware('permission:country-management-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $searchValue = $request->searchValue;
        // dd($searchValue);
        $countries = Country::orderBy('country_name', 'ASC')
            ->where(function ($q) use ($searchValue) {
                if ($searchValue != "") {
                    $q->orWhere('country_name', 'like', '%' . $searchValue . '%');
                }
            })
            ->paginate(8);
        $countryTable = Country::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $countryHtml = view('admin.country.country-result', compact('countries'))->render();
            $countryTableHtml = view('admin.country.table-result', compact('countryTable'))->render();
            return response()->json([
                'countryHtml' => $countryHtml,
                'countryTableHtml' => $countryTableHtml,
                'count' => $countries->count()
            ]);
        }
        return view('admin.country.index', compact('countries','countryTable'));
    }
    public function indexCountryDetail()
    {
        return view('admin.country.country-details');
    }
    public function editCountryIndex(Request $request, $id)
    {
        // dd($id);
        $country = Country::find($id);
        return view('admin.country.edit-country', compact('country'));
    }
    public function store(CountryRequest $request)
    {
        //   dd($request->all());
        $message = "You Have Successfully Created";
        $status = true;
        $country = new Country;
        $user_id = Auth::id();
        $country->country_name = $request->input('country_name');
        $country->country_code = $request->input('country_code');
        $country->country_description = $request->input('country_description');
        // $country->visa_requirements_description = $request->input('visa_requirements_description');
        $country->currency = $request->input('currency');
        $country->is_popular = $request->input('populer');
        $country->status = 1;
        $country->created_by = $user_id;
        $country->updated_by = $user_id;
        if ($request->hasFile('image')) {
            $country->addMediaFromRequest('image')->toMediaCollection('flag_images');
        }
        $country->save();
        // if ($request->hasFile('image')) {
        //     $imageDetele = public_path($country->images->getUrl());
        //     if (is_file($imageDetele)) {
        //         unlink($imageDetele);
        //     }
        // }
        return response()->json([
            'status' => $status,
            'message' => $message,
            "redirect_location" => url("/country")
        ]);
    }
    public function destroy($id)
    {
        $message = "You Have Successfully Deleted";
        $status = true;

        $country = Country::find($id);
        // dd($country);
        $university = University::where('country_id', $id)->get();
        if ($university->count() > 0) {
            $status = false;
            $message = "You Can't Delete this Country ! It Is Already Assigned To A University!First You Delete the University";
        } else {
            $country->delete();
            $country->stateDelete()->delete();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,

        ]);
    }
    public function update(CountryRequest $request, $id)
    {
        $message = "You Have Made No Changes To Save";
        $status = false;

        $country = Country::find($id);
        $user_id = Auth::id();
        $country->country_name = $request->input('country_name');
        $country->country_code = $request->input('country_code');
        $country->country_description = $request->input('country_description');
        $country->currency = $request->input('currency');
        $country->visa_requirements_description = $request->input('visa_requirements_description');
        $country->updated_by = $user_id;
        $country->is_popular = $request->input('populer');

        if ($request->hasFile('image')) {
            $country->clearMediaCollection('flag_images');
            $country->addMediaFromRequest('image')->toMediaCollection('flag_images');

            $message = "You Have Successfully Updated";
            $status = true;
        }
        $country->save();
        // if ($request->hasFile('image')) {
        //     $imageDetele = public_path($homeBanner->images->getUrl());
        //     if (is_file($imageDetele)) {
        //         unlink($imageDetele);
        //     }
        // }
        if ($country->wasChanged()) {
            $message = "You Have Successfully Updated";
            $status = true;
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            "redirect_location" => url("/country")
        ]);
    }
    // public function changeStatus(Request $request)
    // {
    //     $id = $request->id;
    //     $country = Country::find($id);

    //     if ($country->status == 1) {
    //         $country->status = 0;
    //     } else {
    //         $country->status = 1;
    //     }
    //     $country->save();
    //     return response()->json([
    //         'status' => 'Successfully Changed Status'

    //     ]);
    // }
    public function changeStatus(Request $request)
    {
        $message = "Successfully Changed Status";
        $status = true;
        $id = $request->id;
        $country = Country::find($id);
        $university = University::where('country_id', $id)->get();
        if ($university->count() > 0) {
            if ($country->status == 0) {
                $country->status = 1;
                $country->save();
                $message = "Successfully Changed Status";
                $status = true;
            } else {
                $status = false;
                $message = "You Can't Change The Status ! It Is Already Assigned To A University !First You Change The University From Country";
            }
        } else {
            if ($country->status == 1) {
                $country->status = 0;
            } else {
                $country->status = 1;
            }
            $country->save();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'country'=>$country
        ]);
    }
}
