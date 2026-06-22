<?php

namespace App\Http\Controllers;

use App\Models\TeacherLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherLeaveController extends Controller
{
    /**
     * Show teacher's own leave history (embedded in dashboard view, not standalone page).
     * Returns data used by the teacher dashboard.
     */
    public function myLeaves()
    {
        return TeacherLeave::where('teacher_id', Auth::id())
            ->latest()
            ->get();
    }

    /**
     * POST /teacher/leave/apply
     */
    public function apply(Request $request)
    {
        $data = $request->validate([
            'from_date'   => 'required|date|after_or_equal:today',
            'to_date'     => 'required|date|after_or_equal:from_date',
            'reason'      => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $data['teacher_id'] = Auth::id();
        $data['status']     = 'pending';

        TeacherLeave::create($data);

        return back()->with('leave_success', 'Your leave application has been sent to the admin.');
    }

    /**
     * DELETE /teacher/leave/{leave}/cancel  — teacher cancels a pending leave
     */
    public function cancel(TeacherLeave $leave)
    {
        abort_unless($leave->teacher_id === Auth::id(), 403);
        abort_unless($leave->status === 'pending', 422, 'Only pending leaves can be cancelled.');

        $leave->delete();

        return back()->with('leave_success', 'Leave application cancelled.');
    }
}
