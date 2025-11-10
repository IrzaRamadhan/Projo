<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// SPRINT-2: Scheduled Maintenance Notifications
// Run setiap hari jam 8 pagi untuk check asset yang perlu maintenance
Schedule::command('maintenance:notify')
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->emailOutputOnFailure(config('mail.from.address'));
