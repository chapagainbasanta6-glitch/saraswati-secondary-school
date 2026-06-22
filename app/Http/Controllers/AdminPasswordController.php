<?php

namespace App\Http\Controllers;

use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPasswordController extends Controller
{
    public function index()
    {
        $requests = PasswordResetRequest::where('status', 'pending')->latest()->get();
        return view('admin.password_requests', compact('requests'));
    }

    public function resolve(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        $resetRequest = PasswordResetRequest::findOrFail($id);
        $user = User::where('email', $resetRequest->email)->firstOrFail();

        $user->update(['password' => Hash::make($request->new_password)]);
        $resetRequest->update(['status' => 'resolved']);

        return back()->with('success', 'Password for ' . $user->email . ' has been reset.');
    }
}
