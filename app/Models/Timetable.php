<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = [
        'teacher_id', 'class', 'stream', 'day',
        'subject', 'start_time', 'end_time', 'room',
    ];
}
