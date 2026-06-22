<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $assignedClasses = $user->assigned_classes ?? [];

        // Determine which class to view: default to request input, fallback to first assigned class
        $currentClass = $request->get('class', $assignedClasses[0] ?? null);

        // Security Check: Block teachers from manually typing a class name they don't own in the URL
        if (!in_array($currentClass, $assignedClasses)) {
            abort(403, 'Unauthorized access to this class roster.');
        }

        // Fetch students belonging strictly to the selected class branch
        $students = Student::where('class', $currentClass)->orderBy('name', 'asc')->get();

        // Handle dates (Default to today)
        $date = $request->get('date', Carbon::today()->toDateString());

        // Fetch existing attendance logs for this class on this date
        $existingAttendance = Attendance::where('class', $currentClass)
                                        ->where('date', $date)
                                        ->pluck('status', 'student_id')
                                        ->orderBy('roll_no', 'ASC')
                                        ->toArray();

        return view('attendance.attendance', compact('students', 'assignedClasses', 'currentClass', 'date', 'existingAttendance'));
    }
    public function monthData(Request $request)
{
    $class = $request->get('class');
    $date  = $request->get('date', date('Y-m-d'));
    $year  = date('Y', strtotime($date));
    $month = date('n', strtotime($date));

    // Get students for this class (reuse your existing query)
    $students = Student::where('class', $class)
                       ->orderBy('roll_no')
                       ->get();

    $studentIds = $students->pluck('id');

    // All attendance records for this class in this month
    $records = Attendance::whereIn('student_id', $studentIds)
                         ->whereYear('date', $year)
                         ->whereMonth('date', $month)
                         ->get();

    // Build matrix: [studentId][day] = status
    $matrix = [];
    $totals = [];

    foreach ($studentIds as $sid) {
        $matrix[$sid] = [];
        $totals[$sid] = ['P' => 0, 'A' => 0, 'L' => 0];
    }

    foreach ($records as $rec) {
        $day = (int) date('j', strtotime($rec->date));
        $matrix[$rec->student_id][$day] = $rec->status; // 'P', 'A', 'L', or 'H'
        if (isset($totals[$rec->student_id][$rec->status])) {
            $totals[$rec->student_id][$rec->status]++;
        }
    }

    return response()->json([
        'success'         => true,
        'month'           => date('F Y', strtotime($date)),
        'monthlyMatrix'   => $matrix,
        'attendanceTotals'=> $totals,
    ]);
}
}
