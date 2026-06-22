<?php

namespace App\Http\Controllers;

use App\Models\TeacherLeave;
use App\Models\TeacherNotice;
use Illuminate\Http\Request;

class AdminTeacherRequestsController extends Controller
{
    /* ══════════════════════════════════════
     |  LEAVE REQUESTS
     ══════════════════════════════════════ */

    public function leaveIndex(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = TeacherLeave::with('teacher')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $leaves = $query->paginate(15);

        $counts = [
            'all'      => TeacherLeave::count(),
            'pending'  => TeacherLeave::where('status','pending')->count(),
            'approved' => TeacherLeave::where('status','approved')->count(),
            'declined' => TeacherLeave::where('status','declined')->count(),
        ];

        return view('admin.teacher_leaves', compact('leaves', 'counts'));
    }

    public function leaveApprove(Request $request, TeacherLeave $leave)
    {
        $request->validate(['admin_note' => 'nullable|string|max:500']);
        $leave->update(['status' => 'approved', 'admin_note' => $request->admin_note]);
        return back()->with('req_success', "Leave approved for {$leave->teacher->name}.");
    }

    public function leaveDecline(Request $request, TeacherLeave $leave)
    {
        $request->validate(['admin_note' => 'nullable|string|max:500']);
        $leave->update(['status' => 'declined', 'admin_note' => $request->admin_note]);
        return back()->with('req_success', "Leave declined for {$leave->teacher->name}.");
    }

    /* ══════════════════════════════════════
     |  NOTICE REQUESTS
     ══════════════════════════════════════ */

    public function noticeIndex(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = TeacherNotice::with('teacher')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $notices = $query->paginate(10);

        $counts = [
            'all'       => TeacherNotice::count(),
            'pending'   => TeacherNotice::where('status','pending')->count(),
            'approved'  => TeacherNotice::where('status','approved')->count(),
            'cancelled' => TeacherNotice::where('status','cancelled')->count(),
        ];

        return view('admin.teacher_notices', compact('notices', 'counts'));
    }

    public function noticeApprove(Request $request, TeacherNotice $notice)
    {
        $request->validate(['admin_note' => 'nullable|string|max:500']);
        $notice->update([
            'status'      => 'approved',
            'admin_note'  => $request->admin_note,
            'approved_at' => now(),
        ]);
        return back()->with('req_success', "Notice \"{$notice->title}\" approved and is now live on the notices page.");
    }

    public function noticeCancel(Request $request, TeacherNotice $notice)
    {
        $request->validate(['admin_note' => 'nullable|string|max:500']);
        $notice->update([
            'status'     => 'cancelled',
            'admin_note' => $request->admin_note,
        ]);
        return back()->with('req_success', "Notice \"{$notice->title}\" has been cancelled.");
    }
}
