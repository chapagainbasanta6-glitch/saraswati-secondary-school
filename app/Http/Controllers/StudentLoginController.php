<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentLoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'student') {
            return redirect()->route('student.dashboard');
        }
        return view('student.login');
    }

    public function login(Request $request)
    {
        $method = $request->input('login_method', 'roll');

        $request->validate([
            'password' => 'required|string',
        ]);

        if ($method === 'roll') {
            $request->validate([
                'roll_no' => 'required',
                'class'   => 'required|in:9,10,11,12',
                'stream'  => 'required|in:technical,general',
            ]);

            $student = User::where('role',    'student')
                           ->where('class',   $request->class)
                           ->where('stream',  $request->stream)
                           ->where('roll_no', (int) $request->roll_no)
                           ->first();
        } else {
            $request->validate([
                'email' => 'required|email',
            ]);

            $student = User::where('role',  'student')
                           ->where('email', $request->email)
                           ->first();
        }

        if (! $student || ! Hash::check($request->password, $student->password)) {
            return back()
                ->withInput()
                ->with('error', 'Invalid credentials. Please check your details and try again.');
        }

        Auth::login($student, true);

        return redirect()->route('student.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('student.login');
    }
}
