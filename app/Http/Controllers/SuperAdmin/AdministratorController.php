<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdministratorController extends Controller
{
    public function index(Request $request)
    {
        // Get query parameters for filtering
        $search = $request->input('search');
        $status = $request->input('status');
        $type = $request->input('type');

        $query = Admin::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status !== null && $status !== '') {
            if ($status === 'active') {
                $query->where('status', 1);
            } elseif ($status === 'inactive') {
                $query->where('status', 0);
            }
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        $admins = $query->paginate(10);
        $roles = Role::all();

        return view('layout.superadmin.administrator', compact('admins', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'    => 'required|string|max:255|unique:admins,username',
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'bio_data'    => 'nullable|string',
            'email'       => 'required|email|max:255|unique:admins,email',
            'password'    => 'required|string|min:6|confirmed',
            'role'        => 'required|exists:roles,name',
            'type'        => 'required|string|in:admin,manager,editor,moderator',
            'status'      => 'required|boolean',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('admin_photos', 'public');
        }

        $admin = Admin::create([
            'username'    => $request->username,
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'designation' => $request->designation,
            'bio_data'    => $request->bio_data,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'status'      => $request->status,
            'type'        => $request->type,
            'photo'       => $photoPath,
        ]);

        $admin->assignRole($request->role);

        return redirect()->route('superadmin.admins.index')->with('success', 'Administrator created successfully.');
    }

    public function show($id)
    {
        $admin = Admin::findOrFail($id);
        return response()->json([
            'success' => true,
            'admin' => $admin
        ]);
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        $roles = Role::all();
        
        return response()->json([
            'success' => true,
            'admin' => $admin,
            'roles' => $roles
        ]);
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'username'    => 'required|string|max:255|unique:admins,username,' . $id,
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'bio_data'    => 'nullable|string',
            'email'       => 'required|email|max:255|unique:admins,email,' . $id,
            'password'    => 'nullable|string|min:6|confirmed',
            'type'        => 'required|string|in:admin,manager,editor,moderator',
            'status'      => 'required|boolean',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        $photoPath = $admin->photo;
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($admin->photo) {
                Storage::disk('public')->delete($admin->photo);
            }
            $photoPath = $request->file('photo')->store('admin_photos', 'public');
        }

        $updateData = [
            'username'    => $request->username,
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'designation' => $request->designation,
            'bio_data'    => $request->bio_data,
            'email'       => $request->email,
            'status'      => $request->status,
            'type'        => $request->type,
            'photo'       => $photoPath,
        ];

        // Update password only if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $admin->update($updateData);

        // Update role if provided
        if ($request->filled('role')) {
            $admin->syncRoles([$request->role]);
        }

        return redirect()->route('superadmin.admins.index')->with('success', 'Administrator updated successfully.');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        
        // Prevent deleting yourself
        if ($admin->id === auth()->id()) {
            return redirect()->route('superadmin.admins.index')->with('error', 'You cannot delete your own account.');
        }

        // Delete photo if exists
        if ($admin->photo) {
            Storage::disk('public')->delete($admin->photo);
        }

        $admin->delete();

        return redirect()->route('superadmin.admins.index')->with('success', 'Administrator deleted successfully.');
    }
}