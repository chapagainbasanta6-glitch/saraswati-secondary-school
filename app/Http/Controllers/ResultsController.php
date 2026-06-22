<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;

class ResultsController extends Controller
{
   public function result()
{
    $user = Auth::user();

    $results = Result::where('student_name', $user->name)
                     ->where('class', $user->class)
                     ->where('stream', $user->stream)
                     ->where('published', 1)
                     ->get();

    $studentName = $user->name;
    $class       = $user->class;
    $stream      = $user->stream;
    $examType    = 'Annual';
    $year        = date('Y');

    if ($results->isEmpty()) {
        return view('results.result', compact('results', 'studentName', 'class', 'stream', 'examType', 'year'));
    }

    return view('results.result', compact('results', 'studentName', 'class', 'stream', 'examType', 'year'));
}
    // ── Admin/Teacher: full results index ──
    public function index()
    {
        $results = Result::where('published', 1)->get();

        $buildStream = function ($streamName) use ($results) {
            return $results
                ->where('stream', $streamName)
                ->groupBy('class')
                ->map(function ($classGroup) {
                    $students = $classGroup
                        ->groupBy('student_id')
                        ->map(fn($rows) => [
                            'student_name' => $rows->first()->student_name,
                            'student_id'   => $rows->first()->student_id,
                            'class'        => $rows->first()->class,
                            'subjects'     => $rows->keyBy('subject'),
                            'gpa'          => round($rows->avg('gpa'), 2),
                            'total_marks'  => $rows->sum('total'),
                        ]);

                    $sorted = $students
                        ->sortByDesc('total_marks')
                        ->sortByDesc('gpa')
                        ->values();

                    $rank    = 1;
                    $prevGpa = null;
                    $prevTot = null;

                    $ranked = $sorted->map(function ($s, $i) use (&$rank, &$prevGpa, &$prevTot) {
                        if ($s['gpa'] === $prevGpa && $s['total_marks'] === $prevTot) {
                            $s['rank'] = $rank - 1;
                        } else {
                            $s['rank'] = $rank;
                        }
                        $prevGpa = $s['gpa'];
                        $prevTot = $s['total_marks'];
                        $rank++;
                        return $s;
                    });

                    return $ranked->sortBy('rank')->values();
                })
                ->sortKeys();
        };

        $technical = $buildStream('technical');
        $general   = $buildStream('general');

        $techSubjectsByClass = [
            '9'  => [
                'Mathematics', 'English', 'Nepali', 'Science',
                'Optional Mathematics', 'C Programming',
                'Electro-System', 'Computer Fundamentals & Applications', 'Website Design',
            ],
            '10' => [
                'Mathematics', 'English', 'Nepali', 'Science',
                'Optional Mathematics', 'C++', 'DBMS', 'mp', 'Computer Hardware',
            ],
            '11' => [
                'Mathematics', 'English', 'Nepali', 'Physics', 'Chemistry',
                'Java Programming', 'Operating System',
                'Computer Organization & Architecture', 'Web & Mobile App Development',
            ],
            '12' => [
                'Mathematics', 'English', 'Social Studies', 'Physics', 'Chemistry',
                'Visual Programming', 'Computer Network',
                'Contemporary Technology', 'Software Engineering & Project',
            ],
        ];

        return view('results.index', compact('technical', 'general', 'techSubjectsByClass'));
    }

    // ── Student: view their own marksheet ──
    public function studentResult(Request $request)
    {
        $studentId = $request->query('student_id');
        $class     = $request->query('class');
        $stream    = $request->query('stream');
        $examType  = $request->query('exam_type', 'Annual');
        $year      = $request->query('year', date('Y'));

        $results = Result::where('student_id', $studentId)
                         ->where('class', $class)
                         ->where('stream', $stream)
                         ->where('published', 1)
                         ->get();

        $studentName = $results->first()->student_name ?? 'N/A';
        $class       = $results->first()->class         ?? $class;

        return view('results.result', compact(
            'results',
            'studentName',
            'class',
            'stream',
            'examType',
            'year'
        ));
    }
}
