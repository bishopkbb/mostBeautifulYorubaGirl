<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

use function Pest\Laravel\get;
use function Pest\Laravel\withHeaders;

it('serves the English home page at the root', function () {
    get('/')->assertOk();

    expect(app()->getLocale())->toBe('en');
});

it('serves each language at its own address', function (string $locale) {
    get("/$locale")->assertOk();

    expect(app()->getLocale())->toBe($locale)
        ->and(URL::getDefaultParameters())->toBe(['locale' => $locale]);
})->with(['en', 'yo']);

it('does not know other languages', function (string $path) {
    get($path)->assertNotFound();
})->with(['/fr', '/YO', '/yoruba']);

it('never redirects by the language of the device', function (string $path, string $locale) {
    withHeaders(['Accept-Language' => 'yo-NG,yo;q=0.9'])
        ->get($path)
        ->assertOk()
        ->assertHeaderMissing('Location');

    expect(app()->getLocale())->toBe($locale);
})->with([['/', 'en'], ['/en', 'en']]);

it('takes the language from the address even when the device asks for another', function () {
    withHeaders(['Accept-Language' => 'en-GB'])->get('/yo')->assertOk();

    expect(app()->getLocale())->toBe('yo');
});

it('keeps the language out of what the page code receives', function () {
    Route::middleware(SetLocale::class)->prefix('{locale}')->get('/probe', fn (Request $request) => response()->json($request->route()?->parameters() ?? ['no route']));

    get('/yo/probe')->assertOk()->assertExactJson([]);
});

it('shows error pages in the language of the address', function () {
    get('/yo/no-such-page')->assertNotFound()->assertSee('A kò rí ojú-ewé yẹn.');
    get('/en/no-such-page')->assertNotFound()->assertSee('We could not find that page.');
    get('/no-such-page')->assertNotFound()->assertSee('We could not find that page.');
});
