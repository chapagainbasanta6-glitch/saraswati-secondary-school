<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimsController extends Controller
{

    public function role($role)
    {
        if ($role === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }
        return redirect()->route('student.select');
    }
    public function index()
{
    return view('sims.index');
}
}
