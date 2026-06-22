<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TeacherAuthController extends Controller
{
    // Show login page
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }

        return view('teacher.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {

            $user = Auth::user();

            // Role protection
            if ($user->role !== 'teacher') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'This account does not have teacher access.',
                ])->withInput($request->only('email'));
            }

            // Optional: check active status (recommended)
            if (isset($user->status) && $user->status === 'inactive') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account is deactivated. Contact admin.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->route('teacher.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput($request->only('email'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
