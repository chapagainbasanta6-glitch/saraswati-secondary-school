<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Teacher extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'username', 'password', 'stream', 'classes'];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'classes' => 'array',
        'password' => 'hashed',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'teacher_id');
    }
}
