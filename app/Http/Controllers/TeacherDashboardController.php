<?php

namespace App\Http\Controllers;

use App\Models\TeacherLeave;
use App\Models\TeacherNotice;
use App\Models\User;
use App\Models\Homework;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();

        $stats = [
            'homework_count' => Homework::where('teacher_id', $teacher->id)->count(),
            'students_9'     => User::where('role','student')->where('class','9')->count(),
            'students_10'    => User::where('role','student')->where('class','10')->count(),
            'students_11'    => User::where('role','student')->where('class','11')->count(),
            'students_12'    => User::where('role','student')->where('class','12')->count(),
        ];

        // Teacher's own leave applications
        $myLeaves = TeacherLeave::where('teacher_id', $teacher->id)
            ->latest()
            ->get();

        // Teacher's own submitted notices
        $myNotices = TeacherNotice::where('teacher_id', $teacher->id)
            ->latest()
            ->get();

        return view('teacher.dashboard', compact('teacher', 'stats', 'myLeaves', 'myNotices'));
    }
}
