<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpFoundation\Response;

use function Pest\Laravel\get;
use function Pest\Laravel\getJson;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

beforeEach(fn () => config(['app.debug' => false]));

/** @param TestResponse<Response> $response */
function requestIdOf(TestResponse $response): string
{
    return Arr::string($response->headers->all(), 'x-request-id.0');
}

it('gives every response a request id that differs per request', function () {
    $first = requestIdOf(get('/'));
    $second = requestIdOf(get('/'));

    expect($first)->toMatch('/^[0-9A-Z]{26}$/')->and($second)->not->toBe($first);
});

it('answers json errors in one shape with both languages and the request id', function () {
    $response = getJson('/no-such-page')->assertNotFound();

    expect($response->json())->toBe([
        'code' => 'not_found',
        'message' => ['en' => 'We could not find that page.', 'yo' => 'A kò rí ojú-ewé yẹn.'],
        'request_id' => requestIdOf($response),
    ]);
});

it('hides the cause of a server error', function () {
    Route::get('/boom', fn () => throw new RuntimeException('secret database detail'));

    getJson('/boom')
        ->assertStatus(500)
        ->assertJsonPath('code', 'server_error')
        ->assertDontSee('secret database detail')
        ->assertDontSee('RuntimeException')
        ->assertDontSee('trace');
});

it('keeps the headers that clients need', function () {
    Route::get('/limited', fn () => abort(429, headers: ['Retry-After' => '30']));
    Route::get('/only-get', fn () => 'ok');

    getJson('/limited')->assertStatus(429)->assertHeader('Retry-After', '30')->assertJsonPath('code', 'too_many_requests');
    postJson('/only-get')->assertStatus(405)->assertHeader('Allow')->assertJsonPath('code', 'method_not_allowed');
});

it('leaves validation errors to the framework', function () {
    Route::post('/validate', fn () => request()->validate(['name' => 'required']));

    postJson('/validate')->assertStatus(422)->assertJsonStructure(['message', 'errors' => ['name']]);
});

it('shows one error page with the message in the visitor language and the reference', function () {
    $response = get('/no-such-page')->assertNotFound();

    $response->assertSee('We could not find that page.')->assertSee(requestIdOf($response));
});

it('shows the page in Yoruba when that language is chosen', function () {
    app()->setLocale('yo');

    get('/no-such-page')->assertNotFound()->assertSee('A kò rí ojú-ewé yẹn.');
});

it('renders html errors for forms as the same page', function () {
    Route::get('/only-get', fn () => 'ok');

    post('/only-get')->assertStatus(405)->assertSee('That action is not allowed here.');
});

it('keeps the framework debug page when debug is on', function () {
    config(['app.debug' => true]);
    Route::get('/boom', fn () => throw new RuntimeException('secret database detail'));

    get('/boom')->assertStatus(500)->assertSee('secret database detail');
});
