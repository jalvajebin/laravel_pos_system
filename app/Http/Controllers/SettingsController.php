<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $country = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        return view('admin.settings.index', compact('country'));
    }
}
