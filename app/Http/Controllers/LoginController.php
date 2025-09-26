<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Show the login form
    public function showlogin_form()
    {
        return view('login.login_form');
    }

    // Handle login POST request
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by username
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            // User not found
            return back()->withErrors(['username' => 'User not found.'])->withInput();
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Incorrect password.'])->withInput();
        }

        // Login the user
        Auth::login($user);

        // Redirect based on role
        switch ($user->role_id) {
            case 1:
                return redirect()->route('admin.admin_dashboard');
            case 2:
                return redirect()->route('chef.chef_dashboard');
            case 3:
                return redirect()->route('cashier.cashier_dashboard');
            default:
                Auth::logout();
                return back()->withErrors(['role' => 'Your role is not recognized.']);
        }
    }

    // Logout method (optional)
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login.login_form');
    }
}
