<?php

namespace App\Http\Controllers\Sims;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ClassTeacherAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $assignedClasses = $teacher->assigned_classes ?? [];
        $currentClass = $request->get('class', $assignedClasses[0] ?? null);

        if ($currentClass && !in_array($currentClass, $assignedClasses)) {
            abort(403, 'Unauthorized access.');
        }

        $date = $request->get('date', Carbon::today()->toDateString());
        $nepaliDate = $this->convertToNepaliDate($date);

        $students = User::where('role', 'student')
            ->where('class', $currentClass)
            ->orderByRaw('CAST(roll_no AS UNSIGNED) ASC')
            ->get();

        $existingAttendance = DB::table('attendance_marks')
            ->where('class_name', $currentClass)
            ->where('attendance_date', $date)
            ->pluck('status', 'student_id')
            ->toArray();

        // Monthly matrix for ledger
        $year  = date('Y', strtotime($date));
        $month = date('n', strtotime($date));

        $monthlyRecords = DB::table('attendance_marks')
            ->where('class_name', $currentClass)
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->whereIn('student_id', $students->pluck('id'))
            ->get();

        $monthlyMatrix   = [];
        $attendanceTotals = [];

        foreach ($students as $s) {
            $monthlyMatrix[$s->id]    = [];
            $attendanceTotals[$s->id] = ['P' => 0, 'A' => 0, 'L' => 0];
        }

        foreach ($monthlyRecords as $rec) {
            $day = (int) date('j', strtotime($rec->attendance_date));
            $monthlyMatrix[$rec->student_id][$day] = $rec->status;
            if (isset($attendanceTotals[$rec->student_id][$rec->status])) {
                $attendanceTotals[$rec->student_id][$rec->status]++;
            }
        }

        return view('attendance.attendance', compact(
            'students', 'assignedClasses', 'currentClass',
            'date', 'nepaliDate', 'existingAttendance',
            'monthlyMatrix', 'attendanceTotals'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class' => 'required',
            'date'  => 'required|date',
        ]);

        $date       = $request->date;
        $class      = $request->class;
        $nepaliDate = $this->convertToNepaliDate($date);

        // Holiday mode — mark all students as H and skip alerts
        if ($request->boolean('is_holiday')) {
            $reason = $request->input('holiday_reason', '');
            $students = User::where('role', 'student')
                ->where('class', $class)
                ->pluck('id');

            foreach ($students as $studentId) {
                DB::table('attendance_marks')->updateOrInsert(
                    ['class_name' => $class, 'attendance_date' => $date, 'student_id' => $studentId],
                    ['status' => 'H', 'nepali_date' => $nepaliDate, 'holiday_reason' => $reason, 'teacher_id' => auth()->id(), 'updated_at' => now()]
                );
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Holiday marked for all students.']);
            }
            return redirect()->back()->with('success', 'Holiday marked successfully.');
        }

        // Normal attendance save
        if ($request->has('attendance')) {
            foreach ($request->attendance as $studentId => $status) {
                DB::table('attendance_marks')->updateOrInsert(
                    ['class_name' => $class, 'attendance_date' => $date, 'student_id' => $studentId],
                    ['status' => $status, 'nepali_date' => $nepaliDate, 'teacher_id' => auth()->id(), 'updated_at' => now()]
                );

                // Send WhatsApp alert only for absent or late
                if (in_array($status, ['A', 'L'])) {
                    $student = User::find($studentId);
                    if ($student && $student->parent_phone) {
                        $this->sendWhatsAppNotification($student, $status, $date, $nepaliDate);
                    }
                }
            }
        }

        // Return JSON for AJAX (called from the roster page's fetch())
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Attendance saved and alerts processed.']);
        }

        return redirect()->back()->with('success', 'Attendance saved and alerts processed!');
    }

    public function monthData(Request $request)
    {
        $teacher = auth()->user();
        $assignedClasses = $teacher->assigned_classes ?? [];
        $class = $request->get('class');

        // Security: teacher can only fetch their own assigned classes
        if (!in_array($class, $assignedClasses)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $date  = $request->get('date', Carbon::today()->toDateString());
        $year  = date('Y', strtotime($date));
        $month = date('n', strtotime($date));

        $students = User::where('role', 'student')
            ->where('class', $class)
            ->orderBy('roll_no', 'ASC')
            ->get();

        $studentIds = $students->pluck('id');

        $records = DB::table('attendance_marks')
            ->whereIn('student_id', $studentIds)
            ->where('class_name', $class)
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->get();

        $matrix = [];
        $totals = [];

        foreach ($studentIds as $sid) {
            $matrix[$sid] = [];
            $totals[$sid] = ['P' => 0, 'A' => 0, 'L' => 0];
        }

        foreach ($records as $rec) {
            $day = (int) date('j', strtotime($rec->attendance_date));
            $matrix[$rec->student_id][$day] = $rec->status;
            if (isset($totals[$rec->student_id][$rec->status])) {
                $totals[$rec->student_id][$rec->status]++;
            }
        }

        return response()->json([
            'success'          => true,
            'month'            => date('F Y', strtotime($date)),
            'monthlyMatrix'    => $matrix,
            'attendanceTotals' => $totals,
        ]);
    }

    private function sendWhatsAppNotification($student, $status, $date, $nepaliDate)
{
    $statusText = ($status === 'A') ? 'अनुपस्थित ❌ (Absent)' : 'ढिलो 🕒 (Late)';

    $message = "🏫 Saraswati Secondary School\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "प्रिय अभिभावक,\n\n" .
               "मिति {$date} मा\n" .
               "तपाईंको छोरा/छोरी\n" .
               "👤 {$student->name}\n" .
               "🎓 कक्षा: {$student->class}\n\n" .
               "आज विद्यालयमा {$statusText} हुनुहुन्छ।\n\n" .
               "कृपया ध्यान दिनुहोस् 🙏\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "📞 School: 023-580167";

    try {
        $response = Http::timeout(10)
            ->withHeaders(['Authorization' => config('services.fonnte.token')])
            ->asForm()
            ->post('https://api.fonnte.com/send', [
                'target'      => $student->parent_phone,
                'message'     => $message,
                'countryCode' => '977',
            ]);

        if (!$response->successful()) {
            \Log::warning("Fonnte API error for student {$student->id}: " . $response->body());
        }
    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        \Log::warning("Fonnte connection failed for student {$student->id}: " . $e->getMessage());
    }
}

    private function convertToNepaliDate($englishDate)
    {
        $date = Carbon::parse($englishDate);
        return $date->addYears(56)->addMonths(8)->format('Y-m-d');
    }
}
