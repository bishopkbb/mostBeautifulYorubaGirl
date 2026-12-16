<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

use function Pest\Laravel\artisan;
use function Pest\Laravel\getJson;

beforeEach(function () {
    Redis::flushdb();
    Carbon::setTestNow('2027-03-01 12:00:00');
});

afterEach(fn () => Carbon::setTestNow());

it('records a heartbeat when the scheduler runs', function () {
    artisan('schedule:run');

    expect(Redis::get('scheduler:heartbeat'))->toBe((string) now()->getTimestamp());
});

it('reports ok while the heartbeat is recent', function () {
    artisan('schedule:run');
    Carbon::setTestNow(now()->addSeconds(90));

    getJson('/health/scheduler')
        ->assertOk()
        ->assertExactJson(['status' => 'ok'])
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertHeaderMissing('Set-Cookie');
});

it('raises an alert when the heartbeat is missed', function () {
    $log = Log::spy();
    artisan('schedule:run');
    Carbon::setTestNow(now()->addSeconds(91));

    getJson('/health/scheduler')->assertStatus(503)->assertExactJson(['status' => 'stale']);

    $log->shouldHaveReceived('critical')->once();
});

it('raises an alert when the scheduler has never run', function () {
    $log = Log::spy();

    getJson('/health/scheduler')->assertStatus(503);

    $log->shouldHaveReceived('critical')->once();
});

it('stays quiet while the heartbeat is recent', function () {
    $log = Log::spy();
    artisan('schedule:run');

    getJson('/health/scheduler')->assertOk();

    $log->shouldNotHaveReceived('critical');
});
