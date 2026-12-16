<?php

use App\Logging\Redactor;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\getJson;

const CANARY_EMAIL = 'canary.person@example.com';
const CANARY_NAME = 'Ada Lovelace Canary';

function logFile(): string
{
    $path = sys_get_temp_dir().'/mbyg-log-'.bin2hex(random_bytes(4)).'.log';
    config(['logging.default' => 'single', 'logging.channels.single.path' => $path, 'app.debug' => false]);

    return $path;
}

/**
 * @param  list<string>  $kept
 * @param  list<string>  $dropped
 */
function assertLogged(string $path, array $kept, array $dropped): void
{
    $log = (string) file_get_contents($path);

    foreach ($kept as $text) {
        expect($log)->toContain($text);
    }

    foreach ($dropped as $text) {
        expect($log)->not->toContain($text);
    }
}

it('scrubs personal data and secrets from text', function (string $text) {
    expect(Redactor::scrub("before $text after"))->toBe('before [redacted] after');
})->with([
    'email' => CANARY_EMAIL,
    'Nigerian mobile' => '08031234567',
    'Nigerian mobile with country code' => '+2348031234567',
    'international number' => '+447911123456',
    'bearer token' => 'Bearer abc.def-123_xyz',
    'live provider key' => 'sk_live_abc123XYZ',
    'test provider key' => 'pk_test_abc123XYZ',
]);

it('leaves ordinary diagnostic text alone', function (string $text) {
    expect(Redactor::scrub($text))->toBe($text);
})->with([
    'a reference' => 'Payment ord_1-1 verified for order 01JD0M2Q8Z4N7R5T6V9W3X1Y2A',
    'a count' => '10 votes held for review',
    'a paystack id' => 'notice 4099260516 stored',
]);

it('drops context fields that are not on the allowed list and keeps the request id', function () {
    $path = logFile();

    Log::error('Charge failed', [
        'request_id' => 'REQ-1',
        'contact' => CANARY_EMAIL,
        'buyer' => ['name' => CANARY_NAME],
        'order' => 'public-id-9',
    ]);

    assertLogged($path, ['REQ-1'], [CANARY_EMAIL, CANARY_NAME, 'public-id-9']);
});

it('does not let message placeholders pull in dropped fields', function () {
    $path = logFile();

    Log::error('Charge for {name} failed', ['name' => CANARY_NAME]);

    assertLogged($path, [], [CANARY_NAME]);
});

it('scrubs the message and an allowed field', function () {
    $path = logFile();

    Log::error('Could not email '.CANARY_EMAIL, ['request_id' => CANARY_EMAIL]);

    assertLogged($path, ['[redacted]'], [CANARY_EMAIL]);
});

it('keeps the exception class and scrubs its message', function () {
    $path = logFile();

    Log::error('Job failed', ['exception' => new RuntimeException('duplicate key, email='.CANARY_EMAIL)]);

    assertLogged($path, ['RuntimeException'], [CANARY_EMAIL]);
});

it('reports a thrown error with its request id and no contact data', function () {
    $path = logFile();
    Route::get('/charge', fn () => throw new RuntimeException('Could not charge '.CANARY_EMAIL));

    $requestId = requestIdOf(getJson('/charge')->assertStatus(500));

    assertLogged($path, ['RuntimeException', $requestId], [CANARY_EMAIL]);
});
