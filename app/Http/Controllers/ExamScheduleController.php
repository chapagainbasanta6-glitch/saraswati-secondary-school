<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExamSchedule;
use Carbon\Carbon;

class ExamScheduleController extends Controller
{
    public function index()
    {
        $exams = ExamSchedule::where('teacher_id', auth()->id())->latest()->get();
        return view('teacher.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('teacher.exams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'subject'    => 'required|string|max:100',
            'class'      => 'required|string',
            'stream'     => 'nullable|string',
            'exam_date'  => 'required|date',
            'start_time' => 'required|string',
            'end_time'   => 'required|string',
            'room'       => 'nullable|string|max:50',
            'notes'      => 'nullable|string',
        ]);

        ExamSchedule::create([...$request->only([
            'title','subject','class','stream',
            'exam_date','start_time','end_time','room','notes'
        ]), 'teacher_id' => auth()->id()]);

        return redirect()->route('teacher.exams.index')
                         ->with('success', 'Exam scheduled successfully!');
    }

    public function destroy($id)
    {
        ExamSchedule::where('teacher_id', auth()->id())->findOrFail($id)->delete();
        return back()->with('success', 'Exam deleted.');
    }

    // Student view
    public function studentView(Request $request)
    {
        $class  = $request->class;
        $stream = $request->stream;

        $exams = ExamSchedule::when($class,  fn($q) => $q->where('class', $class))
                             ->when($stream, fn($q) => $q->where('stream', $stream))
                             ->where('exam_date', '>=', now()->toDateString())
                             ->orderBy('exam_date')
                             ->get()
                             ->map(function ($exam) {
                                 $exam->days_left = Carbon::today()
                                     ->diffInDays(Carbon::parse($exam->exam_date), false);
                                 return $exam;
                             });

        return view('student.exams', compact('exams', 'class', 'stream'));
    }
}
