<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timetable;

class TimetableController extends Controller
{
    public function index()
    {
        $timetables = Timetable::where('teacher_id', auth()->id())->get()
                               ->groupBy('day');
        return view('teacher.timetable.index', compact('timetables'));
    }

    public function create()
    {
        return view('teacher.timetable.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class'      => 'required|string',
            'stream'     => 'nullable|string',
            'day'        => 'required|string',
            'subject'    => 'required|string|max:100',
            'start_time' => 'required|string',
            'end_time'   => 'required|string',
            'room'       => 'nullable|string|max:50',
        ]);

        Timetable::create([...$request->only([
            'class','stream','day','subject','start_time','end_time','room'
        ]), 'teacher_id' => auth()->id()]);

        return redirect()->route('teacher.timetable.index')
                         ->with('success', 'Timetable entry added!');
    }

    public function destroy($id)
    {
        Timetable::where('teacher_id', auth()->id())->findOrFail($id)->delete();
        return back()->with('success', 'Entry deleted.');
    }

    // Student view
    public function studentView(Request $request)
    {
        $class  = $request->class;
        $stream = $request->stream;

        $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];

        $timetables = Timetable::when($class,  fn($q) => $q->where('class', $class))
                               ->when($stream, fn($q) => $q->where('stream', $stream))
                               ->get()->groupBy('day');

        return view('student.timetable', compact('timetables', 'days', 'class', 'stream'));
    }
}
