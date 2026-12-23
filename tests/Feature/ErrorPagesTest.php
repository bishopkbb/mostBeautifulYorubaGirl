<?php

use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\get;

beforeEach(fn () => config(['app.debug' => false]));

it('shows a page not found in the style of the site, with the menu, the foot and a heading', function () {
    $html = (string) get('/en/no-such-page')->assertNotFound()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);
    expect($html)->toContain('<h1 class="mt-2 text-balance font-serif text-[clamp(2rem,4.6vw,3.5rem)] font-light leading-tight text-heading">Page not found</h1>');
    expect($html)->toContain('<header')->toContain('<footer')->toContain('id="main"');
    expect($html)->toContain('<title>Page not found (404)</title>');
    expect($html)->toContain('We could not find that page.');
});

it('offers the way home, the contact page and, for a page not found, the pages people look for', function () {
    $html = (string) get('/en/no-such-page')->getContent();

    expect($html)->toContain('Go to the home page')->toContain('href="'.url('/en').'"')->toContain('href="'.url('/en/contact').'"');
    foreach (['about', 'archive', 'contestants', 'tickets', 'gallery', 'blog'] as $page) {
        expect($html)->toContain('href="'.url("/en/$page").'"');
    }
});

it('speaks Yoruba under a Yoruba address, with the links under that language', function () {
    $html = (string) get('/yo/no-such-page')->assertNotFound()->getContent();

    expect($html)->toContain('A kò rí ojú ewé náà')->toContain('A kò rí ojú-ewé yẹn.')->toContain('Padà sí ojú ewé àkọ́kọ́');
    expect($html)->toContain('href="'.url('/yo/about').'"')->toContain('href="'.url('/yo/contact').'"');
});

it('keeps an error page out of the search results and gives it no canonical address', function () {
    $html = (string) get('/en/no-such-page')->getContent();

    expect($html)->toContain('<meta name="robots" content="noindex">');
    expect($html)->not->toContain('rel="canonical"');
    expect($html)->not->toContain('hreflang="x-default"');
    expect((string) get('/en/about')->getContent())->toContain('rel="canonical"');
});

it('shows a server error as the same page, with a reference and never the cause', function () {
    Route::get('/boom', fn () => throw new RuntimeException('secret database detail'));

    $response = get('/boom')->assertStatus(500);
    $html = (string) $response->getContent();

    expect($html)->toContain('Something went wrong')->toContain('(500)')->toContain('Something went wrong on our side.');
    expect($html)->toContain((string) $response->headers->get('X-Request-Id'));
    expect($html)->not->toContain('secret database detail');
    expect($html)->not->toContain('RuntimeException');
    expect($html)->not->toContain('Or look here');
});

it('does not offer the list of pages on an error that is not a missing page', function () {
    Route::get('/only-get', fn () => 'ok');

    $html = (string) \Pest\Laravel\post('/only-get')->assertStatus(405)->getContent();

    expect($html)->toContain('Action not allowed');
    expect($html)->not->toContain('Or look here');
});

it('still answers with a plain page when the layout of the site is what failed', function () {
    app(Vite::class)->useManifestFilename('no-such-manifest.json');

    $response = get('/en/no-such-page')->assertNotFound();
    $html = (string) $response->getContent();

    expect($html)->toContain('<h1>Page not found</h1>')->toContain('We could not find that page.')->toContain('Go to the home page');
    expect($html)->toContain('<meta name="robots" content="noindex">');
});

it('says the same in a json answer, as before', function () {
    $response = \Pest\Laravel\getJson('/en/no-such-page')->assertNotFound();

    expect($response->json('code'))->toBe('not_found');
});
