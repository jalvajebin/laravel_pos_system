<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:currency-view', ['only' => ['index']]);
        $this->middleware('permission:currency-create', ['only' => ['store']]);
        $this->middleware('permission:currency-edit', ['only' => ['edit']]);
        $this->middleware('permission:currency-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        $currencies = Currency::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $html = view('admin.currency.currency-result', compact('currencies'))->render();
            return response()->json([
                'html' => $html,
            ]);
        }
        return view('admin.currency.index', compact('currencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'currency_name' => 'required',
            'currency_code' => 'required',
            'currency_symbol' => 'required',
        ]);

        $currencies = new Currency();
        $currencies->currency_name = $request->input('currency_name');
        $currencies->currency_code = $request->input('currency_code');
        $currencies->currency_symbol = $request->input('currency_symbol');
        $currencies->status = 1;
        $store = $currencies->save();

        if ($store == true) {
            $title = "Added";
            $message = "Currency Added Successfully";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }

    public function edit($id)
    {
        $currencies = Currency::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $currencies
        ]);
    }

    public function update(Request $request)
    {
        $message = "You Have Made No Changes To Save";
        $status = false;
        
        $request->validate([
            'currency_name' => 'required',
            'currency_code' => 'required',
            'currency_symbol' => 'required',
        ]);

        $id = $request->currency_id;
        $currencies = Currency::findOrFail($id);
        $currencies->currency_name = $request->input('currency_name');
        $currencies->currency_code = $request->input('currency_code');
        $currencies->currency_symbol = $request->input('currency_symbol');
        $currencies->save();
        if ($currencies->wasChanged()) {
            $message = "You Have Successfully Updated";
            $status = true;
        }

        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $currencies = Currency::findOrFail($id);

        if ($currencies->status == 1) {
            $currencies->status = 0;
        } else {
            $currencies->status = 1;
        }
        $currencies->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }

    public function destroy($id)
    {
        $currencies = Currency::findOrFail($id);
        $currencies->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
}
