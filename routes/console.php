<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('sitemap:generate')->dailyAt('03:00');
Schedule::command('reservations:expire')->everyMinute();
Schedule::command('notifications:clean-old')->everyMinute()->withoutOverlapping();
Schedule::command('app:clear-logs')->everyMinute()->withoutOverlapping();
