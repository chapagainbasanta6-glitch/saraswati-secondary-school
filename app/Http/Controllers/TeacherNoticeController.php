<?php

namespace App\Http\Controllers;

use App\Models\TeacherNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherNoticeController extends Controller
{
    /**
     * Returns teacher's submitted notices (used in dashboard).
     */
    public function myNotices()
    {
        return TeacherNotice::where('teacher_id', Auth::id())
            ->latest()
            ->get();
    }

    /**
     * POST /teacher/notice/submit
     */
    public function submit(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:255',
            'body'     => 'required|string|max:2000',
            'category' => 'required|in:General,Urgent,Academic,Event,Holiday,Other',
        ]);

        $data['teacher_id'] = Auth::id();
        $data['status']     = 'pending';

        TeacherNotice::create($data);

        return back()->with('notice_success', 'Notice submitted to admin for approval.');
    }

    /**
     * DELETE /teacher/notice/{notice}/withdraw — teacher withdraws a pending notice
     */
    public function withdraw(TeacherNotice $notice)
    {
        abort_unless($notice->teacher_id === Auth::id(), 403);
        abort_unless($notice->status === 'pending', 422, 'Only pending notices can be withdrawn.');

        $notice->delete();

        return back()->with('notice_success', 'Notice withdrawn successfully.');
    }
}
