<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function technical()
    {
        return view('streams.technical');
    }

    public function general()
    {
        return view('streams.general');
    }
}
