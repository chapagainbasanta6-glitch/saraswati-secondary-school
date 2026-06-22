<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // ── Teacher: submit "forgot password" request ──────────────────────────
    public function requestReset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:teachers,email'],
        ]);

        $teacher = Teacher::where('email', $request->email)->firstOrFail();

        // Prevent duplicate pending requests
        $existing = PasswordResetRequest::where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->with('info', 'You already have a pending reset request. Please wait for admin approval.');
        }

        PasswordResetRequest::create([
            'teacher_id' => $teacher->id,
            'status'     => 'pending',
        ]);

        return back()->with('success', 'Your password reset request has been sent to the admin. You will be notified once approved.');
    }

    // ── Teacher: show change-password form (after admin approves + token link) ──
    public function showChangeForm(string $token)
    {
        $resetRequest = PasswordResetRequest::where('token', $token)
            ->where('status', 'approved')
            ->firstOrFail();

        if (! $resetRequest->isTokenValid()) {
            abort(410, 'This password reset link has expired.');
        }

        return view('teacher.change-password', compact('token'));
    }

    // ── Teacher: actually change password ──────────────────────────────────
    public function changePassword(Request $request, string $token)
    {
        $request->validate([
            'password'              => ['required', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ]);

        $resetRequest = PasswordResetRequest::where('token', $token)
            ->where('status', 'approved')
            ->firstOrFail();

        if (! $resetRequest->isTokenValid()) {
            abort(410, 'This password reset link has expired.');
        }

        $teacher = $resetRequest->teacher;
        $teacher->update(['password' => Hash::make($request->password)]);

        // Invalidate the token
        $resetRequest->update([
            'token'            => null,
            'token_expires_at' => null,
            'status'           => 'rejected', // closed/used
        ]);

        // Log the teacher in
        Auth::guard('teacher')->login($teacher);

        return redirect()->route('teacher.dashboard')
            ->with('success', 'Password changed successfully. Welcome back!');
    }
}
