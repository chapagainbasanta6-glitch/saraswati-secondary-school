<?php

namespace App\Console\Commands;

use App\Models\Result;
use App\Models\ResultPublishSchedule;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PublishScheduledResults extends Command
{
    protected $signature   = 'results:publish-scheduled';
    protected $description = 'Auto-publish results whose scheduled date has arrived';

    public function handle(): void
    {
        $today = Carbon::today()->toDateString();

        $due = ResultPublishSchedule::where('executed', false)
            ->where('stopped', false)
            ->whereNotNull('publish_on')
            ->whereDate('publish_on', '<=', $today)
            ->get();

        foreach ($due as $schedule) {
            Result::where('stream', $schedule->stream)
                  ->where('class',  $schedule->class)
                  ->update(['published' => true]);

            $schedule->update(['executed' => true]);

            $this->info("Published: Class {$schedule->class} ({$schedule->stream})");
        }

        if ($due->isEmpty()) {
            $this->info('No results due for publishing today.');
        }
    }
}
