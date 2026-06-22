<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email'       => ['required', 'email'],
            'secret_code' => ['required'],
        ]);

        // Check secret code
        if ($request->secret_code !== '1234') {
            return back()->withErrors(['secret_code' => 'Invalid secret code.'])->withInput();
        }

        // Since no email — just show success message
        // Check if email exists in users table
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with this email.'])->withInput();
        }

        // Save reset request to DB
        \App\Models\PasswordResetRequest::updateOrCreate(
            ['email' => $request->email],
            ['status' => 'pending']
        );

        return back()->with('status', 'Your reset request has been submitted. Please contact the system administrator to get your new password.');
    }
}
