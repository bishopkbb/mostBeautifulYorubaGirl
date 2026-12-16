<?php

use Illuminate\Support\Carbon;

afterEach(fn () => Carbon::setTestNow());

it('lets a test move time without sleeping', function () {
    Carbon::setTestNow('2027-03-01 12:00:00');
    expect(now()->format('H:i:s'))->toBe('12:00:00');

    Carbon::setTestNow(now()->addSeconds(30));
    expect(now()->format('H:i:s'))->toBe('12:00:30');
});
