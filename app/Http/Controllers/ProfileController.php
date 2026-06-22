<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function create()
    {
        $students = DB::table('students')->get();
        return view('result.create', compact('students'));
    }
}
