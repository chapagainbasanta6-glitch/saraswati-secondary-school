<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;

class LeaveController extends Controller
{
    // Student: leave application form
    public function index()
    {
        return view('student.leave.index');
    }

    // Student: submit leave request
    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'class'        => 'required|string',
            'stream'       => 'nullable|string',
            'from_date'    => 'required|date|after_or_equal:today',
            'to_date'      => 'required|date|after_or_equal:from_date',
            'reason'       => 'required|string|min:10|max:1000',
        ]);

        Leave::create($request->only([
            'student_name', 'class', 'stream',
            'from_date', 'to_date', 'reason',
        ]));

        return redirect()->route('student.leave.status')
                         ->with('success', 'Leave request submitted successfully!');
    }

    // Student: view their leave status
    public function status()
    {
        $leaves = Leave::latest()->paginate(10);
        return view('student.leave.status', compact('leaves'));
    }

    // Teacher: view all leave requests
    public function teacherIndex()
    {
        $leaves = Leave::latest()->paginate(15);
        return view('teacher.leave.index', compact('leaves'));
    }

    // Teacher: approve leave
    public function approve($id)
    {
        Leave::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Leave approved.');
    }

    // Teacher: reject leave
    public function reject(Request $request, $id)
    {
        Leave::findOrFail($id)->update([
            'status'       => 'rejected',
            'teacher_note' => $request->note,
        ]);
        return back()->with('success', 'Leave rejected.');
    }
}
