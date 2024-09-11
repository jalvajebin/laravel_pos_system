<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StateController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:country-management-read', ['only' => ['index']]);
        $this->middleware('permission:country-management-add', ['only' => ['store']]);
        $this->middleware('permission:country-management-modify', ['only' => ['edit']]);
        $this->middleware('permission:country-management-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $countries = Country::orderBy('country_name', 'ASC')->where('status', 1)->get();
        $states = State::orderBy('id', 'DESC')->get();
        if ($request->ajax()) {
            $html = view('admin.state.state-result', compact('states'))->render();
            return response()->json([
                'html' => $html,


            ]);
        }
        return view('admin.state.index', compact('countries', 'states'));
    }
    public function store(Request $request)
    {
        //  dd($request->all());
        $message = "You Have Successfully Created";
        $status = true;
        $request->validate(
            [
                'state_name' => [
                    'required',
                    'max:100',
                    Rule::unique('states', 'state_name')->where(function ($query) use ($request) {
                        return $query->where('country_id', $request->input('country_id'))->where('deleted_at', null);
                    }),
                ],
                'country_id' => 'required',

            ],
            [
                'country_id.required' => 'The country field is required.',
                'state_name.required' => 'The state field is required.',

            ]
        );

        $state = new State;
        $user_id = Auth::id();
        $state->state_name = $request->input('state_name');
        $state->country_id = $request->input('country_id');
        $state->status = 1;
        $state->created_by = $user_id;
        $state->updated_by = $user_id;
        $state->save();
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }
    public function destroy(Request $request, $id)
    {
        $state = State::find($id);

        $state->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
    public function edit($id)
    {
        $state = State::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $state
        ]);
    }
    public function update(Request $request)
    {
        $request->validate([
            'state_name' => [
                'required',
                'max:100',
                Rule::unique('states', 'state_name')->ignore($request->state_id)->where(function ($query) use ($request) {
                    return $query->where('country_id', $request->input('country_id'));
                }),
            ],
            'country_id' => 'required',
        ], [
            'country_id.required' => 'The country field is required.',
            'state_name.required' => 'The state field is required.',
        ]);

        $message = "You Have Made No Changes To Save";
        $status = false;
        $request->validate(
            [
                'state_name' => 'required|max:100',
                'country_id' => 'required',

            ],
            [
                'country_id.required' => 'The country field is required.',

            ]
        );
        $id = $request->state_id;
        $state = State::find($id);
        $user_id = Auth::id();
        $state->state_name = $request->input('state_name');
        $state->country_id = $request->input('country_id');
        $state->updated_by = $user_id;
        $state->save();
        if ($state->wasChanged()) {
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
        $state = State::find($id);

        if ($state->status == 1) {
            $state->status = 0;
        } else {
            $state->status = 1;
        }
        $state->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }
}
