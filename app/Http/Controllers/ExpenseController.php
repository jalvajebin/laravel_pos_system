<?php

namespace App\Http\Controllers;

use App\Models\ApplicationSettings;
use App\Models\Expanse;
use App\Models\ExpansesCategory;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses= Expanse::orderBy('id', 'DESC')->get();
        $application = ApplicationSettings::first();
        $warehouses = Warehouse::orderBy('warehouse_name', 'ASC')->where('status', 1)->get();
        $expensescategories = ExpansesCategory::orderBy('espense_category_name', 'ASC')->where('status', 1)->get();
        if ($request->ajax()) {
            $html = view('admin.expense-category.expense-result', compact('application', 'expenses'))->render();
            return response()->json([
                'html' => $html,
            ]);
        }
        return view('admin.expense.index', compact('expenses', 'application', 'warehouses', 'expensescategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'title' => 'required',
            'warehouse' => 'required',
            'expense_category' => 'required',
            'amount' => 'required',
            'details' => 'required',
        ]);

        $expense= new Expanse();
        $expense->date = Carbon::parse($request->input('date'))->format('Y-m-d');
        $expense->title = $request->input('title');
        $expense->warehouse = $request->input('warehouse');
        $expense->expense_category = $request->input('expense_category');
        $expense->amount = $request->input('amount');
        $expense->details = $request->input('details');
        $expense->status = 1;
        $store = $expense->save();

        if ($store == true) {
            $title = "Added";
            $message = "Expense Added Successfully";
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

    public function view($id)
    {
        $data = Expanse::findOrFail($id);
        $application = ApplicationSettings::first();
        $view = view('admin.expense.expense-view', compact('application', 'data'))->render();
        return response()->json([
            'status' => true,
            'data' => $view
        ]);
    }

    public function edit($id)
    {
        $expense = Expanse::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $expense
        ]);
    }

    public function update(Request $request)
    {
        $message = "You Have Made No Changes To Save";
        $status = false;
        
        $request->validate([
            'date' => 'required',
            'title' => 'required',
            'warehouse' => 'required',
            'expense_category' => 'required',
            'amount' => 'required',
            'details' => 'required',
        ]);

        $id = $request->expense_id;
        $expense = Expanse::findOrFail($id);
        $expense->date = Carbon::parse($request->input('date'))->format('Y-m-d');
        $expense->title = $request->input('title');
        $expense->warehouse = $request->input('warehouse');
        $expense->expense_category = $request->input('expense_category');
        $expense->amount = $request->input('amount');
        $expense->details = $request->input('details');
        $expense->save();
        if ($expense->wasChanged()) {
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
        $expense = Expanse::findOrFail($id);

        if ($expense->status == 1) {
            $expense->status = 0;
        } else {
            $expense->status = 1;
        }
        $expense->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }

    public function destroy($id)
    {
        $expense = Expanse::findOrFail($id);
        $expense->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
}
