<?php

namespace App\Http\Controllers;

use App\Models\ApplicationSettings;
use App\Models\Country;
use App\Models\Currency;
use App\Models\EmailSettings;
use App\Models\PrefixSettings;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Twilio\TwiML\Voice\ApplicationSid;

class SettingsController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:settings-view', ['only' => ['index']]);
        $this->middleware('permission:settings-create', ['only' => ['store']]);
        $this->middleware('permission:settings-edit', ['only' => ['edit']]);
        $this->middleware('permission:settings-delete', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $application = ApplicationSettings::first();
        $prefix = PrefixSettings::first();
        $email = EmailSettings::first();
        $country = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        $currencies = Currency::orderBy('currency_name', 'ASC')->where('status', 1)->get();
        $warehouses = Warehouse::orderBy('warehouse_name', 'ASC')->where('status', 1)->get();
        return view('admin.settings.index', compact('country', 'application', 'prefix', 'email', 'currencies', 'warehouses'));
    }

    public function updateSettings(Request $request)
    {
        // $validate = Validator::make(
        //     $request->all(),
        //     [
        //         'name' => 'required|max:200',
        //         'university_id' => 'required',
        //     ],
        //     [
        //         'university_id.required' => 'University is required'
        //     ]
        // );

        // if ($validate->fails()) {
        //     return response()->json(['success' => false, 'message' => $validate->errors()], 422);
        // }

        DB::beginTransaction();
        try {

            $application = ApplicationSettings::updateOrCreate([
                'id' => $request->id
            ], [
                'company_name' => $request->company_name,
                'phone_no' => $request->phone_no,
                'footer_text' => $request->footer_text,
                'default_currency' => $request->default_currency,
                'default_email' => $request->default_mail,
                'default_warehouse' => $request->default_warehouse,
                'default_customer' => $request->default_customer,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'date_formate' => $request->date_formate,
                'address' => $request->address,
            ]);

            if ($request->hasFile('logo_image')) {
                $application->clearMediaCollection('logo_images');
                $application->addMediaFromRequest('logo_image')->toMediaCollection('logo_images');
                $title = "Success";
                $message = "You Have Successfully Updated";
                $icon = "success";
            }

            if ($request->hasFile('favicon_image')) {
                $application->clearMediaCollection('favicon_images');
                $application->addMediaFromRequest('favicon_image')->toMediaCollection('favicon_images');
                $title = "Success";
                $message = "You Have Successfully Updated";
                $icon = "success";
            }

            DB::commit();

            if (isset($request->id) && !empty($request->id)) {
                $title = "Success";
                $message = "You Have Successfully Updated";
                $icon = "success";
            } else {
                $title = "Success";
                $message = "You Have Successfully Created";
                $icon = "success";
            }

            return response()->json(['success' => true, 'title' => $title, 'message' => $message, 'icon' => $icon]);
        } catch (Exception $e) {

            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function updatePrefix(Request $request)
    {
        DB::beginTransaction();
        try {

            $application = PrefixSettings::updateOrCreate([
                'id' => $request->id
            ], [
                'purchase' => $request->purchase,
                'sales' => $request->sales,
                'expense' => $request->expense,
                'purchase_return' => $request->purchase_return,
                'sales_return' => $request->sales_return,
            ]);

            DB::commit();

            if (isset($request->id) && !empty($request->id)) {
                $title = "Success";
                $message = "You Have Successfully Updated";
                $icon = "success";
            } else {
                $title = "Success";
                $message = "You Have Successfully Created";
                $icon = "success";
            }

            return response()->json(['success' => true, 'title' => $title, 'message' => $message, 'icon' => $icon]);
        } catch (Exception $e) {

            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function updateEmail(Request $request)
    {
        DB::beginTransaction();
        try {

            $application = EmailSettings::updateOrCreate([
                'id' => $request->id
            ], [
                'mailer' => $request->mailer,
                'port' => $request->port,
                'username' => $request->username,
                'name' => $request->name,
                'host' => $request->host,
                'encryption' => $request->encryption,
                'password' => $request->password,
                'mail' => $request->mail,
            ]);

            DB::commit();

            if (isset($request->id) && !empty($request->id)) {
                $title = "Success";
                $message = "You Have Successfully Updated";
                $icon = "success";
            } else {
                $title = "Success";
                $message = "You Have Successfully Created";
                $icon = "success";
            }

            return response()->json(['success' => true, 'title' => $title, 'message' => $message, 'icon' => $icon]);
        } catch (Exception $e) {

            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
