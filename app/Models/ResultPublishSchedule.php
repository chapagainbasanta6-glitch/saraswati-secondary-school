<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultPublishSchedule extends Model
{
    protected $fillable = [
        'stream',
        'class',
        'publish_on',
        'executed',
        'stopped',
    ];

    protected $casts = [
        'publish_on' => 'date',
        'executed'   => 'boolean',
        'stopped'    => 'boolean',
    ];

    public function isLive(): bool
    {
        return $this->executed && !$this->stopped;
    }

    public function isStopped(): bool
    {
        return $this->stopped;
    }

    public function isScheduled(): bool
    {
        return !$this->executed && !$this->stopped && $this->publish_on !== null;
    }
}
