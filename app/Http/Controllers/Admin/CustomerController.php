<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\customerRequest;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class CustomerController extends Controller
{
  function __construct()
  {
    $this->middleware('permission:customers-view', ['only' => ['index']]);
    $this->middleware('permission:customers-create', ['only' => ['store']]);
    $this->middleware('permission:customers-edit', ['only' => ['edit']]);
    $this->middleware('permission:customers-delete', ['only' => ['delete']]);
  }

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
  public function handleImport(Request $request)
  {
    $request->validate([
      'file' => 'required|mimes:xlsx,xls,csv',
    ]);
    $filePath = $request->file('file')->store('temp');
    $importedData = Excel::toArray([], storage_path('app/' . $filePath));
    $sheetData = $importedData[0];
    $headings = array_shift($sheetData);  // Removes and returns the first row (heading row)
    $filteredRows = array_filter($sheetData, function ($row) {
      return array_filter($row);
    });

    return view('admin.customers.map-fields', [
      'headings' => $headings,
      'rows' => $filteredRows,
      'filePath' => $filePath,

    ]);
  }

  public function importWithMapping(Request $request)
  {
    // Validate the request
    $request->validate([
      'filePath' => 'required|string',
      'field_mapping' => 'required|array',
    ]);

    $filePath = $request->input('filePath');
    if (!file_exists(storage_path('app/' . $filePath))) {
      return back()->withErrors(['file' => 'File does not exist.']);
    }
    $mapping = $request->input('field_mapping');
    $importedData = Excel::toArray([], storage_path('app/' . $filePath));
    $rows = $importedData[0];
    array_shift($rows);
    foreach ($rows as $row) {
      $userData = [];

      foreach ($mapping as $index => $dbField) {
        if ($dbField && isset($row[$index])) {
          $userData[$dbField] = $row[$index];
        }
      }

      // Check if required fields are present and not null
      if (!empty($userData['customer_name']) && !empty($userData['email'])) {
        // Only create a new record if required fields are not null
        Customer::create($userData);
      } else {
        // Log or skip the row if required fields are missing
        \Log::warning('Missing required fields for row: ', $row);
      }
    }

    return response()->json([
      'status' => "successful",
      'message' => "Data imported successfully",
    ]);
  }
}
