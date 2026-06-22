<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'teacher_id', 'title', 'body', 'class',
        'stream', 'priority', 'expires_at',
    ];
}
