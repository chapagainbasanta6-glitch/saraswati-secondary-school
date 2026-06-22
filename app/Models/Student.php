<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'name',
        'roll_no',
        'stream',
        'class',
        'parent_phone',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Attendance % for a given array of dates
     */
    public function attendancePercent(array $dates): int
    {
        if (empty($dates)) return 0;
        $records = $this->attendances()
            ->whereIn('date', $dates)
            ->selectRaw("status, COUNT(*) as cnt")
            ->groupBy('status')
            ->pluck('cnt', 'status');

        $present = ($records['P'] ?? 0) + ($records['L'] ?? 0);
        $total   = array_sum($records->toArray());

        return $total > 0 ? (int) round(($present / $total) * 100) : 0;
    }
}
