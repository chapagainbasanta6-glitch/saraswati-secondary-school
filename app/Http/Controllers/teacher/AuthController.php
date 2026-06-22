<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::has('teacher')) {
            return redirect()->route('attendance.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|string',
            'password'   => 'required|string',
        ]);

        $teacher = Teacher::where('teacher_id', strtoupper($request->teacher_id))->first();

        if (!$teacher || !Hash::check($request->password, $teacher->password)) {
            return back()->withErrors(['login' => 'Invalid ID or password.'])->withInput();
        }

        Session::put('teacher', $teacher->toArray());

        return redirect()->route('attendance.index')->with('success', "Welcome back, {$teacher->name}!");
    }

    public function logout()
    {
        Session::forget('teacher');
        return redirect()->route('login');
    }
}
