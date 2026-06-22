<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PopupNotification extends Model
{
    protected $table = 'popup_notifications';

    protected $fillable = [
        'title',
        'message',
        'type',
        'holiday_kind',
        'date_from',
        'date_to',
        'is_active',
    ];

    protected $casts = [
        'date_from'  => 'date',
        'date_to'    => 'date',
        'is_active'  => 'boolean',
    ];

    /**
     * Only notifications that are active and within their date range (or have no dates).
     */
    public function scopeActive($query)
    {
        $today = Carbon::today();

        return $query->where('is_active', true)
            ->where(function ($q) use ($today) {
                $q->whereNull('date_from')
                  ->orWhere('date_from', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('date_to')
                  ->orWhere('date_to', '>=', $today);
            });
    }

    /**
     * Is the school/admin fully closed today due to this notification?
     * Returns true only when type=holiday AND holiday_kind=full.
     */
    public function isFullAdminHoliday(): bool
    {
        return $this->type === 'holiday' && $this->holiday_kind === 'full';
    }

    /**
     * Is school closed but admin open?
     */
    public function isPartialHoliday(): bool
    {
        return $this->type === 'holiday' && $this->holiday_kind === 'partial';
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'holiday' => '#185FA5',
            'event'   => '#D85A30',
            'exam'    => '#3B6D11',
            default   => '#534AB7',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        if ($this->type === 'holiday') {
            return $this->holiday_kind === 'partial' ? 'Admin Open' : 'Full Holiday';
        }
        return match($this->type) {
            'event'   => 'Event',
            'exam'    => 'Exam Notice',
            default   => 'Announcement',
        };
    }
}
