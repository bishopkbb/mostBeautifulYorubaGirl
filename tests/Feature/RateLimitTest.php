<?php

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\call;

beforeEach(function () {
    Redis::flushdb();
    config(['app.debug' => false]);

    foreach (['code-send', 'checkout-start', 'scanner', 'forms'] as $limiter) {
        Route::post("/probe/$limiter", fn () => 'ok')->middleware("throttle:$limiter");
    }
});

/**
 * @param  array<string, string>  $input
 * @return list<array{mixed, mixed}>
 */
function limitsOf(string $limiter, array $input = ['contact' => 'a@b.c', 'email' => 'a@b.c'], ?string $device = 'd1', string $ip = '10.0.0.1'): array
{
    $request = Request::create('/', 'POST', $input, $device === null ? [] : ['device' => $device], [], ['REMOTE_ADDR' => $ip]);
    $definition = RateLimiter::limiter($limiter) ?? throw new LogicException("No limiter named $limiter");

    $limits = array_filter(Arr::wrap($definition($request)), fn ($limit) => $limit instanceof Limit);

    return array_values(array_map(fn (Limit $limit) => [$limit->maxAttempts, $limit->decaySeconds], $limits));
}

/** @param array<string, string> $input */
function hit(string $limiter, array $input = [], ?string $device = null, string $ip = '10.0.0.1', ?string $token = null): int
{
    return call('POST', "/probe/$limiter", $input, $device === null ? [] : ['device' => $device], [], array_filter([
        'REMOTE_ADDR' => $ip,
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => $token === null ? null : "Bearer $token",
    ]))->getStatusCode();
}

it('sets the starting limits of each route class', function (string $limiter, array $expected) {
    expect(limitsOf($limiter))->toBe($expected);
})->with([
    'public pages' => ['pages', [[300, 60]]],
    'status polling' => ['polling', [[60, 60]]],
    'enquiry forms' => ['forms', [[3, 3600]]],
    'contestant sign-up' => ['sign-up', [[5, 3600]]],
    'contestant sign-in' => ['sign-in', [[10, 900]]],
    'dashboard sign-in' => ['dashboard-sign-in', [[5, 900], [5, 900]]],
    'verification code send' => ['code-send', [[3, 900], [10, 86400], [5, 3600], [20, 3600]]],
    'checkout start' => ['checkout-start', [[10, 3600], [20, 3600], [60, 3600]]],
    'order lookup' => ['order-lookup', [[5, 86400], [20, 86400]]],
    'scanner checks' => ['scanner', [[5, 1]]],
    'provider notices' => ['notices', [[10000, 60]]],
]);

it('skips a limit whose subject is missing so anonymous requests do not share a bucket', function () {
    expect(limitsOf('code-send', input: [], device: null))->toBe([[20, 3600]])
        ->and(limitsOf('checkout-start', input: [], device: null))->toBe([[60, 3600]]);
});

it('counts a contact once however its email is written', function () {
    for ($i = 0; $i < 3; $i++) {
        hit('code-send', ['contact' => 'Ada@Example.com'], ip: "10.0.1.$i");
    }

    expect(hit('code-send', ['contact' => ' ada@example.com '], ip: '10.0.1.9'))->toBe(429);
});

it('limits a contact, a device and an address separately', function () {
    for ($i = 0; $i < 3; $i++) {
        hit('code-send', ['contact' => 'one@example.com'], ip: "10.0.2.$i");
    }
    expect(hit('code-send', ['contact' => 'one@example.com'], ip: '10.0.2.9'))->toBe(429)
        ->and(hit('code-send', ['contact' => 'two@example.com'], ip: '10.0.2.9'))->toBe(200);

    for ($i = 0; $i < 5; $i++) {
        hit('code-send', ['contact' => "d$i@example.com"], device: 'shared', ip: "10.0.3.$i");
    }
    expect(hit('code-send', ['contact' => 'd9@example.com'], device: 'shared', ip: '10.0.3.9'))->toBe(429);
});

it('limits a scanner credential and not its neighbours', function () {
    // A minute instead of a second, so the count does not depend on how fast the requests run.
    // The real per-second value is pinned in the table of limits above.
    RateLimiter::for('scanner', fn (Request $request) => Limit::perMinute(5)->by($request->bearerToken() ?? 'none'));

    for ($i = 0; $i < 5; $i++) {
        hit('scanner', token: 'credential-a');
    }

    expect(hit('scanner', token: 'credential-a'))->toBe(429)
        ->and(hit('scanner', token: 'credential-b'))->toBe(200);
});

it('answers a limit with the uniform error and a retry time', function () {
    for ($i = 0; $i < 3; $i++) {
        hit('forms');
    }

    $response = call('POST', '/probe/forms', [], [], [], ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_ACCEPT' => 'application/json']);

    expect($response->getStatusCode())->toBe(429)
        ->and($response->headers->get('Retry-After'))->not->toBeNull()
        ->and($response->json('code'))->toBe('too_many_requests');
});

it('does not let a payment or code request through when the counter store is down', function () {
    config(['database.redis.default.port' => 1]);
    app()->forgetInstance('redis');
    Redis::clearResolvedInstance('redis');

    expect(hit('checkout-start', ['contact' => 'a@b.c']))->toBe(500)
        ->and(hit('code-send', ['contact' => 'a@b.c']))->toBe(500);
});
