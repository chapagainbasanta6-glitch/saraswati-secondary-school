<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    /**
     * POST /api/attendance/save
     * Called by the React attendance portal when teacher clicks "Save Attendance"
     */
    public function save(Request $request): JsonResponse
    {
        $request->validate([
            'class_name'        => 'required|string',
            'date'              => 'required|date',
            'records'           => 'required|array',
            'records.*.student' => 'required|string',
        ]);

        $className = $request->class_name;
        $date      = $request->date;

        // Determine stream from class name
        $stream = str_starts_with($className, 'Tech') ? 'technical' : 'general';

        // Map React's P/A/L to full words stored in DB
        $statusMap = [
            'P' => 'present',
            'A' => 'absent',
            'L' => 'late',
        ];

        $saved = 0;
        foreach ($request->records as $record) {
            $isHoliday = (bool) ($record['is_holiday'] ?? false);
            $rawStatus = $record['status'] ?? null;

            // Normalise status — accept both 'P' and 'present'
            $status = null;
            if (!$isHoliday && $rawStatus) {
                $status = $statusMap[$rawStatus] ?? $rawStatus;
                if (!in_array($status, ['present', 'absent', 'late'])) {
                    $status = null;
                }
            }

            Attendance::updateOrCreate(
                [
                    'student_name' => $record['student'],
                    'class_name'   => $className,
                    'date'         => $date,
                ],
                [
                    'stream'         => $stream,
                    'status'         => $status,
                    'is_holiday'     => $isHoliday,
                    'holiday_reason' => $record['holiday_reason'] ?? null,
                    'teacher_id'     => null,
                ]
            );

            // Send WhatsApp alert for absent or late
            // Convert full word back to single letter that the job expects
            if (in_array($status, ['absent', 'late'])) {
                $phone = $record['phone'] ?? null;
                if ($phone && $phone !== '98XXXXXXXX' && strlen($phone) >= 10) {
                    try {
                        \App\Jobs\SendWhatsAppAttendanceAlert::dispatch(
                            parentPhone: $phone,
                            studentName: $record['student'],
                            className:   $className,
                            status:      $status === 'absent' ? 'A' : 'L', // ← fixed
                            date:        $date,
                        )->onQueue('whatsapp');
                    } catch (\Throwable $e) {
                        \Log::warning('WhatsApp dispatch failed: ' . $e->getMessage());
                    }
                }
            }

            $saved++;
        }

        return response()->json([
            'message' => 'Attendance saved successfully.',
            'saved'   => $saved,
            'class'   => $className,
            'date'    => $date,
        ]);
    }

    /**
     * GET /api/attendance/monthly?class_name=Technical 11&month=2026-06
     */
    public function monthlyReport(Request $request): JsonResponse
    {
        $request->validate([
            'class_name' => 'required|string',
            'month'      => 'required|string',
        ]);

        [$year, $month] = explode('-', $request->month);

        $records = Attendance::where('class_name', $request->class_name)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get(['student_name', 'date', 'status', 'is_holiday', 'holiday_reason']);

        $grouped = [];
        foreach ($records as $rec) {
            $dateStr = \Carbon\Carbon::parse($rec->date)->format('Y-m-d');
            $grouped[$rec->student_name][$dateStr] = [
                'status'         => $rec->status,
                'is_holiday'     => (bool) $rec->is_holiday,
                'holiday_reason' => $rec->holiday_reason,
            ];
        }

        return response()->json(['students' => $grouped]);
    }

    /**
     * GET /api/attendance/summary?class_name=Technical 11&date=2026-06-07
     */
    public function summary(Request $request): JsonResponse
    {
        $request->validate([
            'class_name' => 'required|string',
            'date'       => 'required|date',
        ]);

        $records = Attendance::where('class_name', $request->class_name)
            ->whereDate('date', $request->date)
            ->get(['status', 'is_holiday']);

        return response()->json([
            'present' => $records->where('status', 'present')->count(),
            'absent'  => $records->where('status', 'absent')->count(),
            'late'    => $records->where('status', 'late')->count(),
            'holiday' => $records->where('is_holiday', true)->count(),
            'total'   => $records->count(),
        ]);
    }
}
