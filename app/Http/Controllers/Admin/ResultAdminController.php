<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Result;

class ResultAdminController extends Controller
{
    public function index()
    {
        $results = Result::all();
        return view('admin.results.index', compact('results'));
    }

    public function create()
    {
        return view('admin.results.create');
    }

    public function store(Request $request)
    {
        Result::create([
            'student_name' => $request->student_name,
            'roll_no' => $request->roll_no,
            'class' => $request->class,
            'grade' => $request->grade
        ]);

        return redirect('/admin/results');
    }
}
