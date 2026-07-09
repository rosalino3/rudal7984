<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('draws:generate-schedules --days=90')
    ->weeklyOn(0, '00:00')
    ->description('Generate draw schedules for next 90 days');