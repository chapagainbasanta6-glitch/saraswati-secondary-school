<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::where('teacher_id', auth()->id())->latest()->get();
        return view('teacher.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('teacher.announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'body'       => 'required|string',
            'class'      => 'required|string',
            'stream'     => 'nullable|string',
            'priority'   => 'required|in:normal,important,urgent',
            'expires_at' => 'nullable|date|after:today',
        ]);

        Announcement::create([...$request->only([
            'title','body','class','stream','priority','expires_at'
        ]), 'teacher_id' => auth()->id()]);

        return redirect()->route('teacher.announcements.index')
                         ->with('success', 'Announcement posted!');
    }

    public function destroy($id)
    {
        Announcement::where('teacher_id', auth()->id())->findOrFail($id)->delete();
        return back()->with('success', 'Announcement deleted.');
    }

    // Student view
    public function studentView(Request $request)
    {
        $class  = $request->class;
        $stream = $request->stream;

        $announcements = Announcement::when($class !== 'all', fn($q) =>
                                $q->where(fn($q2) =>
                                    $q2->where('class', $class)->orWhere('class', 'all')
                                ))
                             ->when($stream, fn($q) => $q->where(fn($q2) =>
                                    $q2->where('stream', $stream)->orWhereNull('stream')
                                ))
                             ->where(fn($q) =>
                                $q->whereNull('expires_at')
                                  ->orWhere('expires_at', '>=', now())
                             )
                             ->latest()
                             ->get();

        return view('student.announcements', compact('announcements'));
    }
}
