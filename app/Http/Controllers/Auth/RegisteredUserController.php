<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        // 1. Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 2. Auto create student profile
        StudentProfile::create([
            'user_id' => $user->id,
            'class' => 'Class 9',
            'stream' => 'general',
            'roll_number' => rand(1, 100),
        ]);

        // 3. Login user automatically
        Auth::login($user);

        return redirect('/sims');
    }
}
