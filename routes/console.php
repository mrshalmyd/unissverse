<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Custom command: clear old notifications
Artisan::command('notifications:clean', function () {
    $deleted = \Illuminate\Notifications\DatabaseNotification::where('read_at', '!=', null)
        ->where('created_at', '<', now()->subDays(30))
        ->delete();
    $this->info("Deleted {$deleted} old notifications.");
})->purpose('Clean up old read notifications older than 30 days')->daily();
