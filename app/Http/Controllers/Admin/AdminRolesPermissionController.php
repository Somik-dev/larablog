<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Log;
use Exception;

class AdminRolesPermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $permissions = Permission::all()->groupBy('group_name');
        $roles = Role::with('permissions')->get();
        return view('admin.roles.index', compact('permissions', 'roles'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|unique:roles,name',
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|exists:permissions,name',
            ]);

            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($request->permissions ?? []);

            return redirect()->route('admin.users.roles')->with('success', 'Role created successfully.');
        } catch (Exception $e) {
            Log::error('Role Store Error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong while creating the role.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $role = Role::findOrFail($id);

            $request->validate([
                'name' => 'required|string|unique:roles,name,' . $role->id,
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|exists:permissions,name',
            ]);

            $role->update(['name' => $request->name]);
            $role->syncPermissions($request->permissions ?? []);

            return redirect()->route('admin.users.roles')->with('success', 'Role updated successfully.');
        } catch (Exception $e) {
            Log::error('Role Update Error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong while updating the role.');
        }
    }

    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);

            // if ($role->name === 'Super Admin') {
            //     return back()->with('error', 'Super Admin role cannot be deleted.');
            // }

            $role->delete();

            return redirect()->route('admin.users.roles')->with('success', 'Role deleted successfully.');
        } catch (Exception $e) {
            Log::error('Role Delete Error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong while deleting the role.');
        }
    }
}
