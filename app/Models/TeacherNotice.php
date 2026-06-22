<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherNotice extends Model
{
    protected $fillable = [
        'teacher_id',
        'title',
        'body',
        'category',
        'status',
        'admin_note',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
