<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\customerRequest;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function index()
    {
      return view('admin.customers.index');
    }
  
    public function store(customerRequest $request)
    {
      // dd($request->all());
      $message = "You Have Successfully Created";
      $status = true;
      $customer = new Customer();
      $user_id = Auth::id();
      $customer->customer_name = $request->input('customer_name');
      $customer->email = $request->input('email');
      $customer->phone_number = $request->input('phone_number');
      $customer->dob = $request->input('dob');
      $customer->country = $request->input('country');
      $customer->city = $request->input('city');
      $customer->address = $request->input('address');
      $customer->status = 1;
      $customer->created_by = $user_id;
      $customer->updated_by = $user_id;
      $customer->save();
      return response()->json([
        'status' => $status,
        'message' => $message,
  
      ]);
    }
  
    public function getData()
    {
      $customers  = Customer::orderBy("id", 'desc');
      return DataTables::of($customers)
        ->addIndexColumn()
        ->editColumn('created_by', function ($data) {
          return ucfirst(createdBy($data->created_by));
        })->editColumn('updated_by', function ($data) {
          return ucfirst(updatedBy($data->updated_by));
        })->make(true);
    }
  
    public function destroy($id)
    {
      $message = "You Have Successfully Deleted";
      $status = true;
      $customer = Customer::find($id);
      $customer->delete();
      return response()->json([
        'status' => $status,
        'message' => $message,
  
      ]);
    }
    public function edit($id)
    {
      $customer = Customer::findOrFail($id);
      return response()->json([
        'status' => true,
        'message' => 'edit list',
        'data' => $customer
      ]);
    }
    public function update(customerRequest $request, $id)
    {
  
      $message = "You Have Made No Changes To Save";
      $status = false;

      $customer = Customer::find($id);
      $user_id = Auth::id();
      $customer->customer_name = $request->input('customer_name');
      $customer->email = $request->input('email');
      $customer->phone_number = $request->input('phone_number');
      $customer->country = $request->input('country');
      $customer->city = $request->input('city');
      $customer->address = $request->input('address');
      $customer->updated_by = $user_id;
      $customer->dob = $request->input('dob');
      $customer->save();
      if ($customer->wasChanged()) {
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
      $supplier = Customer::find($request->id);
      $supplier->status = $request->status;
      $supplier->save();
      return response()->json([
        'message' => 'Successfully Changed Status'
      ]);
    }
}
