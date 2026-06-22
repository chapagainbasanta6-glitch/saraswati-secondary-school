<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = [
        'title',
        'category',
        'short',
        'details',
        'date',
        'image',
        'is_urgent',
    ];

    protected $casts = [
        'is_urgent' => 'boolean',
    ];

    public function scopeUrgent($query)
    {
        return $query->where('is_urgent', true)->latest();
    }
}
