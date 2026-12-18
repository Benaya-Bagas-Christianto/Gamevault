<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('steam:sync-prices')->daily();
Schedule::command('steam:sync-release-dates --broken')->daily();
Schedule::call(fn () => \App\Models\Transaction::expireStalePending())->hourly();
