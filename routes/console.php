<?php

declare(strict_types=1);

use App\Jobs\GenerateFakeTrackRequest;
use Illuminate\Support\Facades\Schedule;

Schedule::daily()
    ->onOneServer()
    ->group(fn () => [
        Schedule::command('sitemap:generate'),
    ]);

// Generate fake track requests every 5 seconds (for testing until mobile app is ready)
Schedule::call(function () {
    GenerateFakeTrackRequest::dispatch();
})->everyMinute();
