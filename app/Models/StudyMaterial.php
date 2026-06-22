<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

  protected $fillable = [
    'teacher_id',
    'title',
    'description',
    'class',
    'stream',
    'subject',
    'file',
    'file_name',
];
}
