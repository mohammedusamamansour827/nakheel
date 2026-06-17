<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily cleanup of old property views (keep 90 days)
Schedule::command('model:prune', ['--model' => 'App\Models\PropertyView'])
    ->daily()
    ->description('Prune old property view records');
