<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordResetRequest extends Model
{
    protected $fillable = [
        'teacher_id',
        'status',
        'token',
        'token_expires_at',
        'admin_note',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isTokenValid(): bool
    {
        return $this->token
            && $this->token_expires_at
            && $this->token_expires_at->isFuture();
    }
}
