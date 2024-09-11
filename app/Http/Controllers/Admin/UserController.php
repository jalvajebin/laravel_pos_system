<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:settings-read', ['only' => ['index']]);
        $this->middleware('permission:settings-add', ['only' => ['store']]);
        $this->middleware('permission:settings-modify', ['only' => ['edit']]);
        $this->middleware('permission:settings-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        $roles = Role::orderBy('id', 'DESC')->where('id', '!=', 1)->get();
        $users = User::orderBy('id', 'DESC')->where('id', '!=', 1)->where('is_admin', 1)->get();
        if ($request->ajax()) {
            $userHtml = view('admin.user.user-result', compact('users'))->render();
            return response()->json([
                'userHtml' => $userHtml,
            ]);
        }

        return view('admin.user.index', compact('roles', 'users'));
    }

    public function store(UserRequest $request)
    {
        // dd($request->all());
        $input = $request->all();
        $user = new User;
        $user_id = Auth::id();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->password = bcrypt($request->get('password'));
        $user->role_id = $request->input('role_id');
        $user->is_admin = 1;
        $user->status = 1;
        $user->created_by = $user_id;
        $user->updated_by = $user_id;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/profile');
            $user->image = $path;
        }
        // if ($request->hasFile('image')) {
        //     $destination = 'storage/profile/' . $user->image;
        //     $file = $request->file('image');
        //     $extension = $file->getClientOriginalExtension();
        //     $filename = time() . '.' . $extension;
        //     $file->move('storage/profile/', $filename);
        //     $user->image = $filename;
        // }
        $user->save();
        $roleId = $request->input('role_id');
        $roles = Role::where('id', $roleId)->first();
        $name = $roles->name;
        $user->assignRole($name);

        return response()->json([
            'status' => true,
            'message' => 'User created successfully',

        ]);
    }
    public function delete(Request $request, $id)
    {

        $user = User::find($id);
        if ($user->image) {
            Storage::delete($user->image);
        }
        $userDetails = User::where('id', $id)->first();
        $roleId = $userDetails->role_id;
        $roles = Role::where('id', $roleId)->first();
        $name = $roles->name;
        $user->removeRole($name);
        $user->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
    public function edit($id)
    {
        $user = User::findOrFail($id);
        if ($user->image) {
            $user->image = env('APP_URL') . Storage::url($user->image);
        }

        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'data' => $user,

        ]);
    }
    public function update(Request $request)
    {

        // $request->validate(
        //     [

        //         'name' => 'required|max:50|min:3',
        //         'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:8|max:16|unique:users,phone',
        //         'email' => 'required|email:rfc,dns|unique:users,email',
        //         'role_id' => 'required',
        //         'user_image' => 'max:2048',


        //     ] 
        // );

        $message = "You Have Made No Changes To Save";
        $status = false;
        $id = $request->user_id;
        $user = User::find($id);
        $user_id = Auth::id();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->role_id = $request->input('role_id');
        $user->updated_by = $user_id;


        if ($request->hasFile('image')) {
            Storage::delete($user->image);
            $path = $request->file('image')->store('public/profile');
            $user->image = $path;
        }
        $user->save();
        DB::table('model_has_roles')->where('model_id', $id)->delete();
        $roleId = $request->input('role_id');
        $roles = Role::where('id', $roleId)->first();
        $name = $roles->name;
        $user->assignRole($name);


        if ($user->wasChanged()) {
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
        $user = User::find($id);

        if ($user->status == 1) {
            $user->status = 0;
        } else {
            $user->status = 1;
        }
        $user->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }
}
