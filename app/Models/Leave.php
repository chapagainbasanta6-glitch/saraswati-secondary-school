<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    protected $fillable = [
        'student_name',
        'class',
        'stream',
        'from_date',
        'to_date',
        'reason',
        'status',
        'teacher_note',
    ];
}
