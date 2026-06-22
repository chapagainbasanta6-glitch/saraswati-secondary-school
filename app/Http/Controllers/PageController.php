<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function autismCentre()
    {
        return view('autism-centre');
    }
}
