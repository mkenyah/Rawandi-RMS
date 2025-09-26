<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    // ✅ Fetch and display all roles with pagination
    public function index()
    {
        $roles = Role::paginate(10); // 10 per page
        return view('admin.show_roles', compact('roles'));
    }

    

    // ✅ Show create role form
    public function create()
    {
        return view('admin.create_roles');
    }

    // ✅ Store new role
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Role::create($validated);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    // ✅ Show edit role form
    public function edit(Role $role)
    {
        return view('admin.edit_role', compact('role'));
    }

    // ✅ Update role
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $role->update($validated);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    // ✅ Delete role
    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
