<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PasswordResetAdminController extends Controller
{
    // ── Admin: list all pending requests (used in dashboard partial) ────────
    public function index()
    {
        $requests = PasswordResetRequest::with('teacher')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->latest()
            ->paginate(20);

        return view('admin.password-reset-requests', compact('requests'));
    }

    // ── Admin: approve → generate token and show link ───────────────────────
    public function approve(PasswordResetRequest $passwordResetRequest)
    {
        $token = Str::random(64);

        $passwordResetRequest->update([
            'status'           => 'approved',
            'token'            => $token,
            'token_expires_at' => now()->addHours(2),
        ]);

        // Build the link to send / show to teacher
        $resetLink = route('teacher.password.change', ['token' => $token]);

        return back()->with('approved_link', $resetLink)
                     ->with('approved_teacher', $passwordResetRequest->teacher->name);
    }

    // ── Admin: reject ────────────────────────────────────────────────────────
    public function reject(Request $request, PasswordResetRequest $passwordResetRequest)
    {
        $passwordResetRequest->update([
            'status'     => 'rejected',
            'admin_note' => $request->input('admin_note'),
        ]);

        return back()->with('success', 'Request rejected.');
    }
}
