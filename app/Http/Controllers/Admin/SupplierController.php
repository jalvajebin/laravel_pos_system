<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\supplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class SupplierController extends Controller
{
  function __construct()
  {
    $this->middleware('permission:suppliers-view', ['only' => ['index']]);
    $this->middleware('permission:suppliers-create', ['only' => ['store']]);
    $this->middleware('permission:suppliers-edit', ['only' => ['edit']]);
    $this->middleware('permission:suppliers-delete', ['only' => ['delete']]);
  }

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

    return view('admin.suppliers.map-fields', [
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
      if (!empty($userData['supplier_name']) && !empty($userData['email'])) {
        // Only create a new record if required fields are not null
        Supplier::create($userData);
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
