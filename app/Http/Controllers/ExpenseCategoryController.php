<?php

namespace App\Http\Controllers;

use App\Models\ExpansesCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $expensecategories = ExpansesCategory::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $html = view('admin.expense-category.expense-category-result', compact('expensecategories'))->render();
            return response()->json([
                'html' => $html,
            ]);
        }
        return view('admin.expense-category.index', compact('expensecategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'espense_category_name' => 'required',
        ]);

        $expensecategory = new ExpansesCategory();
        $expensecategory->espense_category_name = $request->input('espense_category_name');
        $expensecategory->status = 1;
        $store = $expensecategory->save();

        if ($store == true) {
            $title = "Added";
            $message = "Expense Category Added Successfully";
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
        $expensecategory = ExpansesCategory::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $expensecategory
        ]);
    }

    public function update(Request $request)
    {
        $message = "You Have Made No Changes To Save";
        $status = false;
        
        $request->validate([
            'espense_category_name' => 'required',
        ]);

        $id = $request->espense_category_id;
        $expensecategory = ExpansesCategory::findOrFail($id);
        $expensecategory->espense_category_name = $request->input('espense_category_name');
        $expensecategory->save();
        if ($expensecategory->wasChanged()) {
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
        $expensecategory = ExpansesCategory::findOrFail($id);

        if ($expensecategory->status == 1) {
            $expensecategory->status = 0;
        } else {
            $expensecategory->status = 1;
        }
        $expensecategory->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }

    public function destroy($id)
    {
        $currencies = ExpansesCategory::findOrFail($id);
        $currencies->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
}
