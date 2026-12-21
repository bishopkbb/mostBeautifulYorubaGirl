<?php

use App\Time\Clock;
use App\Time\DatabaseClock;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

it('is the clock the application uses for decisions', function () {
    expect(app(Clock::class))->toBeInstanceOf(DatabaseClock::class);
});

it('reads the time of the database, in UTC', function () {
    $time = app(Clock::class)->now();
    $recent = DB::scalar("SELECT ?::timestamptz BETWEEN clock_timestamp() - interval '5 seconds' AND clock_timestamp()", [$time->toIso8601String()]);

    expect($time->getTimezone()->getName())->toBe('UTC')->and($recent)->toBeTrue();
});

it('does not follow the clock of the application server', function () {
    Carbon::setTestNow('2001-01-01 00:00:00');

    expect(app(Clock::class)->now()->year)->toBeGreaterThan(2025);

    Carbon::setTestNow();
});
