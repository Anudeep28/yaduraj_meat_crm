<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
*/

// Daily sweep: flag lots / inventory nearing or past their expiry date.
Schedule::command('meatlife:check-expiry')->dailyAt('01:00');

// Morning digest: notify admin / plant managers about low-stock items per shop.
Schedule::command('meatlife:low-stock-digest')->dailyAt('08:00');

// Weekly expiry alert for shop managers: Monday 07:30.
Schedule::command('meatlife:weekly-expiry-alert')->weeklyOn(1, '07:30');
