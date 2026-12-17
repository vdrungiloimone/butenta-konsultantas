<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Klientų užklausų atsakymai: kas 5 minutes (veikia, kai paleista: php artisan schedule:work)
Schedule::command('requests:answer')->everyFiveMinutes()->withoutOverlapping();
