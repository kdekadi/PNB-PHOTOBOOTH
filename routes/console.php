<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


// Schedule::command('photos:cleanup-expired-gdrive')->everyMinute();
// Schedule::command('photos:cleanup-expired')->everyMinute();

// Hapus file Google Drive yang berusia > 1 bulan (harian)
Schedule::command('photos:cleanup-expired-gdrive')->dailyAt('02:00');

// Hapus file gambar lokal yang berusia > 2 minggu (harian)
Schedule::command('photos:cleanup-expired')->dailyAt('02:15');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
