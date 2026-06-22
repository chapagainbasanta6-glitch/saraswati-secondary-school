<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;



class Homework extends Model
{

protected $table = 'homework'; // add this line
    protected $fillable = [
        'teacher_id',
        'stream',
        'class',
        'subject',
        'title',
        'description',
        'due_date',
        'file',       // legacy single file (keep for backward compat)
        'files',      // NEW: JSON array of file paths
    ];

    protected $casts = [
        'due_date' => 'date',
        'files'    => 'array',   // auto-encode/decode JSON
    ];
  public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    /**
     * Returns a unified flat array of all file paths.
     * Supports both old single-file and new multi-file records.
     */
    public function getFileListAttribute(): array
    {
        // New multi-file
        if (!empty($this->files) && is_array($this->files)) {
            return array_filter($this->files);
        }
        // Legacy single file
        if (!empty($this->file)) {
            return [$this->file];
        }
        return [];
    }
}


