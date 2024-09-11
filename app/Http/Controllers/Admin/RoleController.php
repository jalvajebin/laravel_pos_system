<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\RoleHasPermission;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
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
        // dd( Auth::id());
        $permisionCount = 0;
        $permissions = Permission::get();
        // dd($permissions);
        $permisionCount = (int)ceil($permissions->count() / 4);
        $roles = Role::orderBy('id', 'DESC')->get();
        $roles->map(function($data){
            $data->created_by = User::where('id',$data->created_by)->first()->name ?? "";
            $data->updated_by = User::where('id',$data->updated_by)->first()->name ?? "";
        });
        $roleCount = Role::count();

        if ($request->ajax()) {
            $rolesHtml = view('admin.roles.role-result', compact('roles'))->render();
            return response()->json([
                'rolesHtml' => $rolesHtml,
            ]);
        }
        return view('admin.roles.index', compact('roles', 'permissions', 'permisionCount', 'roleCount'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }
    public function store(Request $request)
    {
        // dd($request->all());

        $message = "you have sucessfully Added";
        $status = true;
        $user_id = Auth::id();

        $this->validate($request, [
            'name' => 'required|unique:roles,name',
            'description' => 'max:200',
        ]);

        $role = Role::create([
            'name' => $request->get('name'),
            // 'description' => $request->get('description'),
            // 'is_driver' => $request->input('is_driver') == TRUE ? '1' : '0',
            'created_by' => $user_id,
            'updated_by' => $user_id

        ]);
        $role->syncPermissions($request->get('permission'));

        return response()->json([
            'status' => true,
            'message' => "You have sucessfully Added"
        ]);
    }
    public function edit(Request $request, $id)
    {
        $permissions = Permission::get();
        $role = Role::find($request->id);
        $permisionCount = 0;
        $permisionCount = (int)ceil($permissions->count() / 4);
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id", $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();
        $html = view('admin.roles.edit-role', compact('role', 'permissions', 'permisionCount', 'rolePermissions'))->render();
        return response()->json([
            'status' => true,
            'message' => 'edit list',
            'html' => $html

        ]);
    }
    public function update(Request $request, $id)
    {
        //   dd($request->all());

        $message = "You Have Successfully Updated";
        $status = true;
        $role = Role::find($id);
        $user_id = Auth::id();
        $role->name = $request->input('name');
        // $role->description = $request->input('description');
        // $role->is_driver = $request->input('is_driver') == TRUE ? '1' : '0';
        $role->updated_by = $user_id;
        $role->save();
        $permission_id = $request->permission_id;
        // dd($permission_id);
        $rolePermissions = RoleHasPermission::where('role_id', $id);
        $rolePermissions->delete();
        // dd($request->get('permission'));
        // dd($role->syncPermissions($request->get('permission')));
        $role->syncPermissions($request->get('permission'));
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }
    public function delete(Request $request, $id)
    {
        $message = "You Have Successfully Deleted";
        $status = true;

        $role = Role::find($id);

        $member = User::where('role_id', $id)->get();
        if ($member->count() > 0) {
            $status = false;
            $message = "You Can't Delete this Role! It Is Already Assigned To A Member! First You Delete The Member";
        } else {
            $role->delete();
            $RoleHasPermissions = RoleHasPermission::where('role_id', $id)->delete();
        }
        // $role->removeRole($id);
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }
}
