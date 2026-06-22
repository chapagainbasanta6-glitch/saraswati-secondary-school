<?php

// FILE: app/Http/Controllers/Admin/AttendanceReportController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AttendanceReportController extends Controller
{
    // ── Class → stream + teacher map ─────────────────────────────────────────
    // NOTE: Teachers are now pulled live from the users table (role=teacher).
    //       This map is only used for stream labelling if a teacher isn't found.
    const CLASS_STREAM = [
        'Nursery'           => 'general',
        'KG'                => 'general',
        'Class 1'           => 'general',
        'Class 2'           => 'general',
        'Class 3'           => 'general',
        'Class 4'           => 'general',
        'Class 5'           => 'general',
        'Class 6'           => 'general',
        'Class 7'           => 'general',
        'Class 8'           => 'general',
        'Class 9'           => 'general',
        'Class 10'          => 'general',
        'Class 11'          => 'general',
        'Class 12'          => 'general',
        'Class 11 (Technical)' => 'technical',
        'Class 12 (Technical)' => 'technical',
        'Technical 9'       => 'technical',
        'Technical 10'      => 'technical',
        'Technical 11'      => 'technical',
        'Technical 12'      => 'technical',
    ];

    // ── Shared data builder ───────────────────────────────────────────────────
    private function buildReportData(string $month, string $stream, bool $showSundays): array
    {
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate   = Carbon::parse($month . '-01')->endOfMonth();

        // Working days for the month
        $days = collect(CarbonPeriod::create($startDate, $endDate))
            ->filter(fn($d) => $showSundays || !$d->isSunday())
            ->map(fn($d) => $d->toDateString())
            ->values();

        // All distinct classes that have students in the DB
        $allClassesInDb = User::where('role', 'student')
            ->whereNotNull('class')
            ->distinct()
            ->pluck('class')
            ->sort()
            ->values();

        // Filter by stream if requested
        $allClasses = $allClassesInDb->filter(function ($cls) use ($stream) {
            if ($stream === 'all') return true;
            $s = self::CLASS_STREAM[$cls] ?? 'general';
            return $s === $stream;
        })->values();

        // Pull all students for these classes from users table
        $studentsRaw = User::where('role', 'student')
            ->whereIn('class', $allClasses)
            ->orderByRaw('CAST(roll_no AS UNSIGNED) ASC')
            ->get(['id', 'name', 'class', 'roll_no']);

        // Group students by class
        $allStudents = [];
        foreach ($studentsRaw as $s) {
            $allStudents[$s->class][] = ['id' => $s->id, 'name' => $s->name, 'roll_no' => $s->roll_no];
        }

        // Get student IDs for the query
        $studentIds = $studentsRaw->pluck('id');

        // Pull all attendance records for these students this month
        $rawRecords = DB::table('attendance_marks')
            ->whereIn('student_id', $studentIds)
            ->whereYear('attendance_date', $startDate->year)
            ->whereMonth('attendance_date', $startDate->month)
            ->get(['student_id', 'class_name', 'attendance_date', 'status', 'holiday_reason']);

        // Build fast lookup: [student_id][date] = ['status'=>, 'is_holiday'=>]
        $attendanceMap = [];
        foreach ($rawRecords as $rec) {
            $date = is_string($rec->attendance_date)
                ? $rec->attendance_date
                : Carbon::parse($rec->attendance_date)->toDateString();
            $attendanceMap[$rec->student_id][$date] = [
                'status'     => $rec->status,
                'is_holiday' => $rec->status === 'H',
                'reason'     => $rec->holiday_reason ?? '',
            ];
        }

        // Pull teacher names: teacher whose assigned_classes contains this class
        $teachers = User::where('role', 'teacher')
            ->whereNotNull('assigned_classes')
            ->get(['name', 'assigned_classes']);

        $classTeacherMap = [];
        foreach ($teachers as $t) {
            $assigned = is_array($t->assigned_classes)
                ? $t->assigned_classes
                : json_decode($t->assigned_classes, true) ?? [];
            foreach ($assigned as $cls) {
                $classTeacherMap[$cls] = $t->name;
            }
        }

        // Build per-class summaries
        $classSummaries = collect();

        foreach ($allClasses as $cls) {
            $students = $allStudents[$cls] ?? [];

            // Detect holiday dates for this class
            $holidayDates = collect();
            foreach ($students as $s) {
                foreach ($attendanceMap[$s['id']] ?? [] as $date => $info) {
                    if ($info['is_holiday']) $holidayDates->push($date);
                }
            }
            $holidayDates = $holidayDates->unique();

            $workDays = $days->filter(fn($d) => !$holidayDates->contains($d))->count();

            $totalPresent = 0;
            $totalAbsent  = 0;
            $totalLate    = 0;
            $atRisk       = 0;

            foreach ($students as $s) {
                $p = 0; $a = 0; $l = 0;
                foreach ($days as $day) {
                    $rec = $attendanceMap[$s['id']][$day] ?? null;
                    if ($rec && !$rec['is_holiday']) {
                        if ($rec['status'] === 'P') $p++;
                        if ($rec['status'] === 'A') $a++;
                        if ($rec['status'] === 'L') $l++;
                    }
                }
                $totalPresent += $p;
                $totalAbsent  += $a;
                $totalLate    += $l;

                $logged = $p + $a + $l;
                if ($workDays > 0 && $logged > 0 && round(($p / $workDays) * 100) < 75) {
                    $atRisk++;
                }
            }

            $classSummaries->push([
                'class_name'     => $cls,
                'stream'         => self::CLASS_STREAM[$cls] ?? 'general',
                'teacher'        => $classTeacherMap[$cls] ?? '—',
                'total_students' => count($students),
                'total_present'  => $totalPresent,
                'total_absent'   => $totalAbsent,
                'total_late'     => $totalLate,
                'at_risk_count'  => $atRisk,
            ]);
        }

        return compact(
            'days', 'allClasses', 'allStudents',
            'attendanceMap', 'classSummaries'
        );
    }

    // ── GET /admin/attendance-report ─────────────────────────────────────────
   // ── GET /admin/attendance-report ─────────────────────────────────────────
public function index(Request $request)
{
    $month       = $request->get('month', now()->format('Y-m'));
    $stream      = $request->get('stream', 'all');
    $showSundays = (bool) $request->get('show_sundays', 0);

    // Get the data from your builder
    $data = $this->buildReportData($month, $stream, $showSundays);

    // FIX: Define $records to prevent the Undefined Variable error.
    // If you were using this for a list, ensure you map the data correctly.
    // Assuming $data['classSummaries'] or similar is what the view expects as $records:
    $records = $data['classSummaries'];

    return view('admin.attendance-report', array_merge($data, [
        'month'       => $month,
        'stream'      => $stream,
        'showSundays' => $showSundays,
        'records'     => $records, // Explicitly pass the variable here
    ]));
}

    // ── GET /admin/attendance-report/live ────────────────────────────────────
    // Called by JS every 30 seconds to refresh stats without page reload
    public function live(Request $request)
    {
        $month       = $request->get('month', now()->format('Y-m'));
        $stream      = $request->get('stream', 'all');
        $showSundays = (bool) $request->get('show_sundays', 0);

        $data = $this->buildReportData($month, $stream, $showSundays);

        // Build a compact payload for the frontend
        $payload = [
            'classSummaries' => $data['classSummaries'],
            'studentRows'    => [],
            'updatedAt'      => now()->format('H:i:s'),
        ];

        // Build per-student per-day data for live cell updates
        foreach ($data['allClasses'] as $cls) {
            $students = $data['allStudents'][$cls] ?? [];
            foreach ($students as $s) {
                $row = [
                    'id'      => $s['id'],
                    'class'   => $cls,
                    'days'    => [],
                    'p'       => 0,
                    'a'       => 0,
                    'l'       => 0,
                ];
                foreach ($data['days'] as $day) {
                    $rec = $data['attendanceMap'][$s['id']][$day] ?? null;
                    $status = $rec ? $rec['status'] : null;
                    $row['days'][$day] = $status;
                    if ($status === 'P') $row['p']++;
                    if ($status === 'A') $row['a']++;
                    if ($status === 'L') $row['l']++;
                }
                $payload['studentRows'][] = $row;
            }
        }

        return response()->json($payload);
    }

    // ── GET /admin/attendance-report/export ──────────────────────────────────
    public function exportCsv(Request $request)
    {
        $month       = $request->get('month', now()->format('Y-m'));
        $stream      = $request->get('stream', 'all');
        $showSundays = false;

        $data = $this->buildReportData($month, $stream, $showSundays);
        extract($data);

        $filename = "attendance_{$month}_{$stream}.csv";
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-cache, no-store, must-revalidate',
        ];

        $callback = function () use ($allClasses, $allStudents, $attendanceMap, $days) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

            $dayHeaders = $days->map(fn($d) => Carbon::parse($d)->format('d M'))->toArray();
            fputcsv($handle, array_merge(['Class', 'Roll', 'Student'], $dayHeaders, ['P', 'A', 'L', '%']));

            foreach ($allClasses as $cls) {
                $students = $allStudents[$cls] ?? [];

                // Detect holidays
                $holDates = collect();
                foreach ($students as $s) {
                    foreach ($attendanceMap[$s['id']] ?? [] as $date => $info) {
                        if ($info['is_holiday']) $holDates->push($date);
                    }
                }
                $holDates = $holDates->unique();
                $workDays = $days->filter(fn($d) => !$holDates->contains($d))->count();

                foreach ($students as $s) {
                    $row = [$cls, '#' . str_pad($s['roll_no'], 2, '0', STR_PAD_LEFT), $s['name']];
                    $p = $a = $l = 0;

                    foreach ($days as $day) {
                        $rec = $attendanceMap[$s['id']][$day] ?? null;
                        if (!$rec) { $row[] = '–'; continue; }
                        $row[] = $rec['status'];
                        if ($rec['status'] === 'P') $p++;
                        if ($rec['status'] === 'A') $a++;
                        if ($rec['status'] === 'L') $l++;
                    }

                    $pct   = $workDays > 0 ? round(($p / $workDays) * 100) . '%' : '—';
                    array_push($row, $p, $a, $l, $pct);
                    fputcsv($handle, $row);
                }

                fputcsv($handle, []); // blank row between classes
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
