<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily deadline / approval reminders (requires the scheduler cron entry, see README)
Schedule::command('tasks:remind')->dailyAt('07:30');
