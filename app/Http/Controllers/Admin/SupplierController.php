<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\supplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class SupplierController extends Controller
{
  public function index()
  {
    return view('admin.suppliers.index');
  }

  public function store(supplierRequest $request)
  {
    // dd($request->all());
    $message = "You Have Successfully Created";
    $status = true;
    $supplier = new Supplier();
    $user_id = Auth::id();
    $supplier->supplier_name = $request->input('supplier_name');
    $supplier->email = $request->input('email');
    $supplier->phone_number = $request->input('phone_number');
    $supplier->country = $request->input('country');
    $supplier->city = $request->input('city');
    $supplier->address = $request->input('address');
    $supplier->status = 1;
    $supplier->created_by = $user_id;
    $supplier->updated_by = $user_id;
    $supplier->save();
    return response()->json([
      'status' => $status,
      'message' => $message,

    ]);
  }

  public function getData()
  {
    $suppliers  = Supplier::orderBy("id", 'desc');
    return DataTables::of($suppliers)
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
    $supplier = Supplier::find($id);
    $supplier->delete();
    return response()->json([
      'status' => $status,
      'message' => $message,

    ]);
  }
  public function edit($id)
  {
    $supplier = Supplier::findOrFail($id);
    return response()->json([
      'status' => true,
      'message' => 'edit list',
      'data' => $supplier
    ]);
  }
  public function update(supplierRequest $request, $id)
  {

    $message = "You Have Made No Changes To Save";
    $status = false;
    $supplier = Supplier::find($id);
    $user_id = Auth::id();
    $supplier->supplier_name = $request->input('supplier_name');
    $supplier->email = $request->input('email');
    $supplier->phone_number = $request->input('phone_number');
    $supplier->country = $request->input('country');
    $supplier->city = $request->input('city');
    $supplier->address = $request->input('address');
    $supplier->updated_by = $user_id;
    $supplier->save();
    if ($supplier->wasChanged()) {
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
    $supplier = Supplier::find($request->id);
    $supplier->status = $request->status;
    $supplier->save();
    return response()->json([
      'message' => 'Successfully Changed Status'
    ]);
  }
}
