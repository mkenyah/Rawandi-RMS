<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // ----------------------------
    // CREATE USER
    // ----------------------------
    public function create()
    {
        $roles = Role::all(); // fetch all roles
        return view('admin.create_users', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_id'   => ['required', 'integer'],
            'full_name' => ['required', 'string', 'max:255'],
            'username'  => ['required', 'string', 'max:100', 'unique:users,username'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'contact'   => ['nullable', 'string', 'max:20'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User();
        $user->role_id           = $validated['role_id'];
        $user->full_name         = $validated['full_name'];
        $user->username          = $validated['username'];
        $user->email             = $validated['email'];
        $user->contact           = $validated['contact'] ?? null;
        $user->password          = Hash::make($validated['password']);
        $user->email_verified_at = now();
        $user->remember_token    = Str::random(60);
        $user->save();

        return redirect()
            ->route('admin.create_users')
            ->with('success', 'User created successfully.');
    }

    // ----------------------------
    // LIST USERS
    // ----------------------------
  public function index()
{
    // ✅ This gives a LengthAwarePaginator (supports firstItem, lastItem, links)
    $users = User::with('role')->paginate(10);

    return view('admin.show_users', compact('users'));
}


    // ----------------------------
    // EDIT USER
    // ----------------------------
    public function edit($id)
    {
        $user  = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.edit_user', compact('user', 'roles'));
    }

    // ----------------------------
    // UPDATE USER
    // ----------------------------
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role_id'   => ['required', 'integer'],
            'full_name' => ['required', 'string', 'max:255'],
            'username'  => ['required', 'string', 'max:100', "unique:users,username,{$id}"],
            'email'     => ['required', 'email', 'max:255', "unique:users,email,{$id}"],
            'contact'   => ['nullable', 'string', 'max:20'],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->role_id   = $validated['role_id'];
        $user->full_name = $validated['full_name'];
        $user->username  = $validated['username'];
        $user->email     = $validated['email'];
        $user->contact   = $validated['contact'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    // ----------------------------
    // DELETE USER
    // ----------------------------
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
