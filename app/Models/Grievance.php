<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grievance extends Model
{
    protected $fillable = [
        'parent_name',
        'student_name',
        'class',
        'contact_number',
        'email',
        'category',
        'message',
        'attachment',
        'status',
        'admin_response',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    // Category labels
    public static function categories(): array
    {
        return [
            'academic'       => 'Academic',
            'discipline'     => 'Discipline',
            'fee_accounts'   => 'Fee / Accounts',
            'transport'      => 'Transport',
            'hostel'         => 'Hostel',
            'teacher'        => 'Teacher Conduct',
            'bullying'       => 'Bullying / Harassment',
            'infrastructure' => 'Infrastructure / Facilities',
            'health_safety'  => 'Health & Safety',
            'exam_result'    => 'Exam / Result',
            'staff'          => 'Non-Teaching Staff',
            'library'        => 'Library',
            'canteen'        => 'Canteen / Food',
            'other'          => 'Other',
        ];
    }

    // Status badge color for UI
    public function statusColor(): string
    {
        return match ($this->status) {
            'pending'   => 'warning',
            'in_review' => 'info',
            'resolved'  => 'success',
            'closed'    => 'secondary',
            default     => 'secondary',
        };
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->category] ?? ucfirst($this->category);
    }
}
