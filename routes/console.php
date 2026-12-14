<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\BalanceStandardController;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule task to check expired standards daily at midnight
Schedule::call(function () {
    $controller = app()->make(BalanceStandardController::class);
    $controller->checkAndUpdateExpiredStandards();
})->daily()->name('check-expired-standards');

// Alternative: Run every hour if you need more frequent checks
// Schedule::call(function () {
//     $controller = app()->make(BalanceStandardController::class);
//     $controller->checkAndUpdateExpiredStandards();
// })->hourly()->name('check-expired-standards');

// You can also create an Artisan command instead
// php artisan make:command CheckExpiredStandards
