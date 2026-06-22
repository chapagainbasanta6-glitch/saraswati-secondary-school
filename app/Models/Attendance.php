<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Attendance extends Model
{
    protected $fillable = [
        'teacher_id',
        'student_name',
        'class_name',
        'stream',
        'date',
        'status',
        'is_holiday',
        'holiday_reason',
        'note',
    ];

    protected $casts = [
        'date'       => 'date:Y-m-d',
        'is_holiday' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeForClass(Builder $q, string $className): Builder
    {
        return $q->where('class_name', $className);
    }

    public function scopeForMonth(Builder $q, string $yearMonth): Builder
    {
        [$year, $month] = explode('-', $yearMonth);
        return $q->whereYear('date', $year)->whereMonth('date', $month);
    }

    public function scopeForDate(Builder $q, string $date): Builder
    {
        return $q->whereDate('date', $date);
    }

    public function scopeForStream(Builder $q, string $stream): Builder
    {
        return $q->where('stream', $stream);
    }

    // ── Helpers ────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        if ($this->is_holiday) return 'Holiday';
        return match($this->status) {
            'present' => 'Present',
            'absent'  => 'Absent',
            'late'    => 'Late',
            default   => 'Unmarked',
        };
    }
}
