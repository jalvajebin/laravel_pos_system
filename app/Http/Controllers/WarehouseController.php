<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:warehouse-view', ['only' => ['index']]);
        $this->middleware('permission:warehouse-create', ['only' => ['store']]);
        $this->middleware('permission:warehouse-edit', ['only' => ['edit']]);
        $this->middleware('permission:warehouse-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        $country = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        $warehouses = Warehouse::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $html = view('admin.warehouse.warehouse-result', compact('warehouses'))->render();
            return response()->json([
                'html' => $html,
            ]);
        }
        return view('admin.warehouse.index', compact('country', 'warehouses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'warehouse_name' => 'required',
            'phone_number' => 'required',
            'city' => 'required',
            'email' => 'required',
            'country' => 'required',
            'zip_code' => 'required',
        ]);

        $warehouse = new Warehouse();
        $warehouse->warehouse_name = $request->input('warehouse_name');
        $warehouse->phone_number = $request->input('phone_number');
        $warehouse->city = $request->input('city');
        $warehouse->email = $request->input('email');
        $warehouse->country = $request->input('country');
        $warehouse->zip_code = $request->input('zip_code');
        $warehouse->status = 1;
        $store = $warehouse->save();

        if ($store == true) {
            $title = "Added";
            $message = "Warehouse Added Successfully";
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
        $warehouse = Warehouse::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $warehouse
        ]);
    }

    public function update(Request $request)
    {
        $message = "You Have Made No Changes To Save";
        $status = false;
        
        $request->validate([
            'warehouse_name' => 'required',
            'phone_number' => 'required',
            'city' => 'required',
            'email' => 'required',
            'country' => 'required',
            'zip_code' => 'required',
        ]);

        $id = $request->warehouse_id;
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->warehouse_name = $request->input('warehouse_name');
        $warehouse->phone_number = $request->input('phone_number');
        $warehouse->city = $request->input('city');
        $warehouse->email = $request->input('email');
        $warehouse->country = $request->input('country');
        $warehouse->zip_code = $request->input('zip_code');
        $warehouse->save();
        if ($warehouse->wasChanged()) {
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
        $warehouse = Warehouse::findOrFail($id);

        if ($warehouse->status == 1) {
            $warehouse->status = 0;
        } else {
            $warehouse->status = 1;
        }
        $warehouse->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }

    public function destroy($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
}
