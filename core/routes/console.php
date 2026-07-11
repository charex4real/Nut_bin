<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Process royalty credits 4× per day (every 6 hours: 00:00, 06:00, 12:00, 18:00).
// The command is idempotent — safe to re-run if a previous run was interrupted.
Schedule::command('royalties:process')->cron('0 */6 * * *')
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/royalties.log'));
