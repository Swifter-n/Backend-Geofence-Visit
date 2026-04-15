<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Schedule::command('vehicle:fetch')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/scheduler.log'));

Schedule::command('app:process-geofence')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/geofence-scheduler.log'));

// Clean old records setiap hari jam 2 pagi (keep 90 days)
Schedule::command('vehicle:clean --days=90 --force')
    ->dailyAt('02:00')
    ->appendOutputTo(storage_path('logs/scheduler.log'));

// Optional: Show stats setiap hari jam 8 pagi
// Schedule::command('vehicle:stats')
//     ->dailyAt('08:00')
//     ->appendOutputTo(storage_path('logs/scheduler.log'));