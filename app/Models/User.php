<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasRoles;
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
  protected $fillable = [
    'name',
    'email',
    'password',
    'plain_password',
    'role',
    'class',
    'roll_no',
    'stream',
    'parent_phone',
    'subject',
    'student_code',      // <--- ADD THIS
    'whatsapp_status',   // <--- ADD THIS
    'callmebot_apikey',  // <--- ADD THIS (Since your controller uses it)
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            //  Converts the DB JSON text string directly into an interactable PHP array
            'assigned_classes'  => 'array',
        ];
    }

    /**
     * WhatsApp Delivery Validation State Check
     */
    public function canReceiveWhatsApp(): bool
    {
        return $this->whatsapp_status === 'active'
            && !empty($this->parent_phone)
            && !empty($this->callmebot_apikey);
    }

    /**
     * Academic Results tracking relation
     */
    public function results()
    {
        return $this->hasMany(Result::class, 'student_id');
    }

    /**
     * Student profile relation
     */
    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    /**
     * Teacher Assignment Tasks distribution relation
     */
    public function homeworks()
    {
        return $this->hasMany(Homework::class, 'teacher_id');
    }
}
