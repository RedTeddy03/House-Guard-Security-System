<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('welcome');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:Admin,Guard,Resident'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found with this email address.'
            ], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid password.'
            ], 401);
        }

        if ($user->role !== $request->role) {
            return response()->json([
                'success' => false,
                'message' => 'Selected role does not match your account role. Your role is: ' . $user->role
            ], 401);
        }

        // Login successful
        Auth::login($user);

        $roleRoutes = [
            'Admin' => route('admin.dashboard'),
            'Guard' => route('guard.dashboard'),
            'Resident' => route('resident.dashboard')
        ];

        return response()->json([
            'success' => true,
            'message' => 'Login successful!',
            'redirect_url' => $roleRoutes[$user->role]
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
