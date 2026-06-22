<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if ($user->role === 'teacher') {
                return redirect('/teacher/dashboard');
            }

            if ($user->role === 'student') {
                return redirect('/student/dashboard');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Invalid login credentials',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
