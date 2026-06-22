<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherLeave extends Model
{
    protected $fillable = [
        'teacher_id', 'from_date', 'to_date',
        'reason', 'description', 'status', 'admin_note',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date'   => 'date',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function getDaysAttribute(): int
    {
        return $this->from_date->diffInDays($this->to_date) + 1;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'approved' => '<span class="badge badge-approved">✅ Approved</span>',
            'declined' => '<span class="badge badge-declined">❌ Declined</span>',
            default    => '<span class="badge badge-pending">⏳ Pending</span>',
        };
    }
}
