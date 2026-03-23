<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AffiliationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:university-management-read', ['only' => ['index']]);
        $this->middleware('permission:university-management-add', ['only' => ['store']]);
        $this->middleware('permission:university-management-modify', ['only' => ['edit']]);
        $this->middleware('permission:university-management-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $affiliations = Affiliation::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $html = view('admin.affiliation.affiliation-result', compact('affiliations'))->render();
            return response()->json([
                'html' => $html,


            ]);
        }
        return view('admin.affiliation.index', compact('affiliations'));
    }
    public function store(Request $request)
    {
        //  dd($request->all());
        $message = "You Have Successfully Created";
        $status = true;
        $request->validate(
            [
                'name' => 'required|max:200',


            ],
            [
                'name.required' => 'The affiliation field is required.',
                'affiliation.max' => 'The affiliation must not be greater than 200 characters.',
            ]
        );

        $affiliation = new Affiliation;
        $user_id = Auth::id();
        $affiliation->name = $request->input('name');
        $affiliation->status = 1;
        $affiliation->created_by = $user_id;
        $affiliation->updated_by = $user_id;

        $affiliation->save();
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }
    public function destroy(Request $request, $id)
    {
        $affiliation = Affiliation::find($id);

        $affiliation->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
    public function edit($id)
    {
        $affiliation = Affiliation::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $affiliation
        ]);
    }
    public function update(Request $request)
    {
        $message = "You Have Made No Changes To Save";
        $status = false;
        $request->validate(
            [
                'name' => 'required|max:100',
            ]
        );
        $id = $request->affiliation_id;
        $affiliation = Affiliation::find($id);
        $user_id = Auth::id();
        $affiliation->name = $request->input('name');
        $affiliation->updated_by = $user_id;
        $affiliation->save();
        if ($affiliation->wasChanged()) {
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
        $affiliation = Affiliation::find($id);

        if ($affiliation->status == 1) {
            $affiliation->status = 0;
        } else {
            $affiliation->status = 1;
        }
        $affiliation->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }
}
