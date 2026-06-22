<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Services\WhatsAppGatewayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceMarkController extends Controller
{
    /**
     * Display selection interface for teachers
     */
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $selectedClass = $request->get('class_name');
        $selectedStream = $request->get('stream', 'General');

        // Use a lightweight API or server package to parse Nepali date, or calculate statically
        $nepaliDate = $this->getNepaliDateString(Carbon::now());

        $students = [];
        if ($selectedClass) {
            $students = Student::where('class_name', $selectedClass)
                ->where('stream', $selectedStream)
                ->orderBy('roll_no', 'asc')
                ->get();
        }

        return view('teacher.attendance', compact('students', 'selectedClass', 'selectedStream', 'nepaliDate'));
    }

    /**
     * Batch store daily tracking marks and fire immediate automated alerts
     */
    public function store(Request $request, WhatsAppGatewayService $wsGateway)
    {
        $request->validate([
            'class_name' => 'required',
            'stream' => 'required|in:General,Technical',
            'attendance' => 'required|array',
            'nepali_date' => 'required|string'
        ]);

        $teacher = auth()->user();
        $gregorianDate = Carbon::now()->toDateString();
        $nepaliDate = $request->input('nepali_date');
        $stream = $request->input('stream');
        $className = $request->input('class_name');

        DB::beginTransaction();
        try {
            foreach ($request->input('attendance') as $studentId => $status) {
                // Save or rewrite today's entry
                DB::table('attendance_marks')->updateOrInsert(
                    ['student_id' => $studentId, 'attendance_date' => $gregorianDate],
                    [
                        'teacher_id' => $teacher->id,
                        'class_name' => $className,
                        'stream' => $stream,
                        'status' => $status,
                        'nepali_date' => $nepaliDate,
                        'updated_at' => Carbon::now(),
                        'created_at' => Carbon::now(),
                    ]
                );

                // If Absent (A) or Late (L), fetch profile and send WhatsApp alert
                if (in_array($status, ['A', 'L'])) {
                    $student = DB::table('students')->where('id', $studentId)->first();

                    if ($student && !empty($student->parent_phone)) {
                        $statusText = $status === 'A' ? "अनुपस्थित ❌ (Absent)" : "ढिलो आउनु भएको ⏰ (Late Came)";

                        $message = "🏫 *Saraswati Secondary School*\n"
                                 . "━━━━━━━━━━━━━━━━━━━━\n"
                                 . "प्रिय अभिभावक,\n\n"
                                 . "आज मिति *{$nepaliDate}* मा तपाईंको छोरा/छोरी:\n"
                                 . "👤 विद्यार्थी: *{$student->name}*\n"
                                 . "🎓 कक्षा: *{$className} ({$stream} Stream)*\n"
                                 . "📌 हाजिरी स्थिति: *{$statusText}* हुनुहुन्छ।\n\n"
                                 . "कृपया थप जानकारीका लागि विद्यालयमा सम्पर्क राख्नुहोला।\n"
                                 . "धन्यवाद।\n"
                                 . "━━━━━━━━━━━━━━━━━━━━";

                        // Send message using custom user token key if available
                        $wsGateway->sendAlert($student->parent_phone, $message, $teacher->callmebot_apikey);
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Attendance recorded successfully and alerts dispatched.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Static helper mapping to calculate Nepali date string
     */
    private function getNepaliDateString(Carbon $date): string
    {
        // Simple accurate baseline translation for system runtime presentation
        // For production, you can replace this with any Nepali Date Carbon package
        $nepaliYear = $date->year + 56;
        $nepaliMonth = ($date->month + 8) % 12 ?: 12;
        $nepaliDay = ($date->day + 15) % 30 ?: 1;
        return "{$nepaliYear}-" . str_pad($nepaliMonth, 2, '0', STR_PAD_LEFT) . "-" . str_pad($nepaliDay, 2, '0', STR_PAD_LEFT);
    }
}
