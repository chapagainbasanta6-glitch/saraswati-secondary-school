<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = [
            1 => [
                'title' => 'Monthly Exam Routine',
                'date' => '2026-05-21',
                'category' => 'exam',
                'short' => 'Class 9–12 exam routine published.',
                'details' => 'Full exam routine for all classes.'
            ],
            2 => [
                'title' => 'Admission Open',
                'date' => '2026-05-20',
                'category' => 'admission',
                'short' => '+2 Admission open.',
                'details' => 'Admission open for Science, Management & Technical.'
            ],
        ];

        return view('notices', compact('notices'));
    }

    public function show($id)
    {
        $notices = [
            1 => [
                'title' => 'Monthly Exam Routine',
                'date' => '2026-05-21',
                'details' => 'Full exam routine details here.'
            ],
            2 => [
                'title' => 'Admission Open',
                'date' => '2026-05-20',
                'details' => 'Admission details here.'
            ],
        ];

        if (!isset($notices[$id])) {
            abort(404);
        }

        return view('notice-details', [
            'notice' => $notices[$id]
        ]);
    }
}
