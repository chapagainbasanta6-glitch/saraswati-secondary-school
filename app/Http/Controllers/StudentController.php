<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Homework;
use App\Models\Result;
use App\Models\User;

class StudentController extends Controller
{
    /* =========================================
       HELPER — get student from session
    ========================================= */
     public function captains()
    {
        return view('students.captains');
    }
    private function getStudent()
    {
        $id = session('student_id');
        if (!$id) return null;
        return User::find($id);
    }

    /* =========================================
       DASHBOARD
    ========================================= */
    public function dashboard()
    {
        $student = $this->getStudent();
        if (!$student) return redirect()->route('student.login');

        return view('student.dashboard', [
            'studentName' => $student->name,
            'class'       => $student->class,
            'stream'      => $student->stream,
        ]);
    }

    /* =========================================
       HOMEWORK
    ========================================= */
    public function homework()
    {
        $student = $this->getStudent();
        if (!$student) return redirect()->route('student.login');

        $homeworks = Homework::where('stream', $student->stream)
            ->where('class', $student->class)
            ->latest()
            ->get()
            ->map(fn($hw) => [
                'title'       => $hw->title,
                'subject'     => $hw->subject,
                'description' => $hw->description,
                'due_date'    => $hw->due_date,
                'file_path'   => $hw->file,
                'file_name'   => $hw->file ? basename($hw->file) : null,
                'uploaded_at' => $hw->created_at,
            ]);

        return view('student.homework', [
            'homeworks'   => $homeworks,
            'studentName' => $student->name,
            'class'       => $student->class,
            'stream'      => $student->stream,
        ]);
    }

    /* =========================================
       RESULT
    ========================================= */
    public function result()
{
    $student = $this->getStudent();
    if (!$student) return redirect()->route('student.login');

    $results = Result::where('student_name', $student->name)
                     ->where('published', 1)
                     ->get();

    $published   = $results->isNotEmpty();
    $studentName = $student->name;
    $class       = $results->first()->class  ?? $student->class  ?? 'N/A';
    $stream      = $results->first()->stream ?? $student->stream ?? 'N/A';
    $examType    = 'Annual';
    $year        = date('Y');

    return view('student.result', compact(
        'results', 'published', 'studentName', 'class', 'stream', 'examType', 'year'
    ));
}

    /* =========================================
       MARKSHEET
    ========================================= */
    public function marksheet($key)
    {
        $student = $this->getStudent();
        if (!$student) return redirect()->route('student.login');

        $results = Result::where('student_id', $student->id)
                         ->where('published', true)
                         ->get();

        if ($results->isEmpty()) {
            return redirect()->route('student.result')
                             ->with('error', 'Result not found or not published yet.');
        }

        return view('student.result.marksheet', [
            'studentName' => $student->name,
            'class'       => $student->class,
            'stream'      => $student->stream,
            'results'     => $results,
            'examType'    => 'Annual',
            'year'        => date('Y'),
        ]);
    }

}
