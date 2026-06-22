<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id',
        'student_name',
        'teacher_name',
        'stream',
        'class',
        'subject',
        'full_theory',
        'full_practical',
        'theory',
        'practical',
        'total',
        'grade',
        'gpa',
        'remarks',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
