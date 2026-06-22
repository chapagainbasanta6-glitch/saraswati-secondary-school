<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Studentauthcontroller extends Controller
{
    // ── Show login form ───────────────────────────────────────────────────
    public function showLogin()
    {
        if (session('student_id')) {
            return redirect()->route('student.dashboard');
        }
        return view('student.login');
    }

    // ── Handle login: student_code + password ─────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'student_code' => 'required|string',
            'password'     => 'required|string',
        ]);

        $student = User::where('student_code', trim($request->student_code))
                       ->where('role', 'student')
                       ->first();

        if (!$student || !Hash::check($request->password, $student->password)) {
            return back()
                ->withInput(['student_code' => $request->student_code])
                ->withErrors(['student_code' => 'Invalid student code or password. Please try again.']);
        }

        // Store everything the dashboard needs in session
        session([
            'student_id'   => $student->id,
            'student_name' => $student->name,
            'student_code' => $student->student_code,
            'class'        => $student->class,
            'stream'       => $student->stream,
        ]);

        return redirect()->route('student.dashboard');
    }

    // ── Dashboard ─────────────────────────────────────────────────────────
    public function dashboard()
    {
        if (!session('student_id')) {
            return redirect()->route('student.login');
        }

        // Re-fetch fresh data from DB (in case admin updates records)
        $student = User::findOrFail(session('student_id'));

        // Pass both $student AND the named vars your existing blade uses
        return view('student.dashboard', [
            'student'     => $student,
            'studentName' => $student->name,
            'class'       => $student->class,
            'stream'      => $student->stream,
        ]);
    }

    // ── Logout ────────────────────────────────────────────────────────────
    public function logout()
    {
        session()->forget([
            'student_id',
            'student_name',
            'student_code',
            'class',
            'stream',
        ]);

        return redirect()->route('student.login')
                         ->with('success', 'You have been signed out successfully.');
    }
}
