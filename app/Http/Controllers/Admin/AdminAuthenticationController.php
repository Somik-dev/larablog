<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdminAuthenticationController extends Controller
{

 public function __construct()
    {
        $this->middleware('auth');
    }

        public function index(){

          $users=User::all();
          $roles=Role::latest()->get();
          return view('admin.users.index',compact('users','roles'));

        }




public function store(Request $request)
{
    try {
        // ✅ Validate input
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id'  => 'required',
            'img'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ Handle image upload
        if ($request->hasFile('img')) {
            $validated['img'] = $this->uploadImage($request->file('img'), 'profile');
        }

        // ✅ Hash the password
        $validated['password'] = bcrypt($validated['password']);

        // ✅ Create user and store to variable
        $user = User::create($validated);

        // ✅ Assign role
        $role = Role::findById($request->role_id);
        $user->assignRole($role->name);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');

    } catch (\Exception $e) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'An error occurred: ' . $e->getMessage());
    }
}







public function destroy($id)
{
    try {
        $user = User::findOrFail($id);

        // Delete blog image if it exists
        $imagePath = public_path('uploads/users/' . $user->img);
        if ($user->img && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        // Delete the user
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'user deleted successfully.');
    } catch (\Exception $e) {
        // Optional: log the error
        \Log::error('Failed to delete user: ' . $e->getMessage());

        return redirect()
            ->route('admin.blogs.index')
            ->with('error', 'Something went wrong while deleting the user.');
    }
}


public function update(Request $request, $id)
{
    try {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role_id'  => 'required',
            'img'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('img')) {
            // Delete old image if exists
            $imagePath = public_path('uploads/users/' . $user->img);
            if ($user->img && File::exists($imagePath)) {
                File::delete($imagePath);
            }

            $validated['img'] = $this->uploadImage($request->file('img'), 'profile');
        }

          $user->update($validated);

          // assign role
            $role = Role::findById($request->role_id);
            $roleName = $role->name;
            $user->syncRoles($roleName);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');

    } catch (\Exception $e) {
        return redirect()
            ->back()
            ->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}





protected function uploadImage($image, $prefix)
{
    $path = public_path('uploads/users/');

    if (!File::exists($path)) {
        File::makeDirectory($path, 0755, true);
    }

    $filename = time() . '_' . $prefix . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME));
    $extension = $image->getClientOriginalExtension();
    $fullFilename = $filename . '.' . $extension;

    $image->move($path, $fullFilename);

    return $fullFilename;
}




}
