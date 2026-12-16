<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

use function Pest\Laravel\getJson;

it('reports ok when the database and redis answer', function () {
    getJson('/health')
        ->assertOk()
        ->assertExactJson(['status' => 'ok', 'checks' => ['database' => 'ok', 'redis' => 'ok']])
        ->assertHeader('Cache-Control', 'no-store, private');
});

it('does not start a session or set a cookie', function () {
    getJson('/health')->assertOk()->assertHeaderMissing('Set-Cookie');
});

it('reports 503 and names only the failing check when the database is down', function () {
    config(['database.connections.pgsql.port' => 1]);
    DB::purge();

    getJson('/health')
        ->assertStatus(503)
        ->assertExactJson(['status' => 'degraded', 'checks' => ['database' => 'fail', 'redis' => 'ok']]);
});

it('reports 503 and names only the failing check when redis is down', function () {
    config(['database.redis.default.port' => 1]);
    Redis::purge();

    getJson('/health')
        ->assertStatus(503)
        ->assertExactJson(['status' => 'degraded', 'checks' => ['database' => 'ok', 'redis' => 'fail']]);
});
