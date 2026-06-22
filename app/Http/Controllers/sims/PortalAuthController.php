<?php

namespace App\Http\Controllers\Sims;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalAuthController extends Controller
{
    public function showLogin()
    {
        // If already logged in, redirect them directly to their attendance sheets
        if (Auth::check()) {
            $user = Auth::user();
            if (!empty($user->assigned_classes) && count($user->assigned_classes) > 0) {
                // Redirect to their first assigned class by default
                return redirect()->route('sims.attendance.index', ['class' => $user->assigned_classes[0]]);
            }
        }

        return view('attendance.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Check if the user has any assigned general or technical classes
            if (empty($user->assigned_classes) || count($user->assigned_classes) === 0) {
                Auth::logout();
                return redirect()->back()->withErrors([
                    'email' => 'Your profile is not assigned to any General (Nursery-12) or Technical (9-12) classes yet.'
                ]);
            }

            // Successfully authenticated, direct them to their first assigned class dashboard
            return redirect()->route('sims.attendance.index', ['class' => $user->assigned_classes[0]]);
        }

        return redirect()->back()->withErrors([
            'email' => 'The provided credentials do not match our school records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('sims.portal');
    }
}
