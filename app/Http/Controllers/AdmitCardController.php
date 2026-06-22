<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entrance;

class AdmitCardController extends Controller
{
    public function show($id)
    {
        $student = Entrance::findOrFail($id);

        return view('admit-card', compact('student'));
    }
}
