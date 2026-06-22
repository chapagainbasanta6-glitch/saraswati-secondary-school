<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    protected $fillable = [
        'teacher_id', 'title', 'subject', 'class',
        'stream', 'exam_date', 'start_time', 'end_time',
        'room', 'notes',
    ];
}
