<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'nepali_date',
        'description',
        'date',
        'image',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
