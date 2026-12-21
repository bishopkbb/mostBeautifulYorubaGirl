<?php

use App\View\Components\Icon;
use App\View\Components\Topbar;
use Illuminate\Http\Request;

use function Pest\Laravel\get;

it('shows the contact details and the Instagram link from the site settings', function () {
    config(['site.contact.email' => 'hello@pageant.test', 'site.contact.phone' => '+234 801 234 5678']);

    get('/en')
        ->assertOk()
        ->assertSee('hello@pageant.test')
        ->assertSee('href="mailto:hello@pageant.test"', false)
        ->assertSee('href="tel:+2348012345678"', false)
        ->assertSee('href="https://www.instagram.com/mostbeautifulyorubagirl/"', false)
        ->assertSee('href="https://www.facebook.com/officialmbygpageant"', false)
        ->assertSee('href="https://x.com/MBYG_"', false);
});

it('opens every social link in a new tab without handing over the page', function () {
    $html = (string) get('/en')->getContent();

    expect(substr_count($html, 'rel="noopener noreferrer"'))->toBe(3)
        ->and(substr_count($html, 'target="_blank"'))->toBe(3);
});

it('names each social link for a screen reader, in both languages', function () {
    get('/en')->assertSee('aria-label="Facebook, opens in a new tab"', false)->assertSee('aria-label="X, opens in a new tab"', false);
    get('/yo')->assertSee('aria-label="X, yóò ṣí nínú táàbù tuntun"', false);
});

it('links to each language and marks the one in use', function (string $path, string $current, string $other) {
    $response = get($path)->assertOk();

    $html = (string) $response->getContent();

    $response->assertSee('href="'.url('/en').'"', false)->assertSee('href="'.url('/yo').'"', false);
    expect($html)->toMatch("/lang=\"$current\"\\s+hreflang=\"$current\"\\s+aria-current=\"true\"/");
    expect($html)->not->toMatch("/lang=\"$other\"\\s+hreflang=\"$other\"\\s+aria-current/");
})->with([
    'the root is English' => ['/', 'en', 'yo'],
    'the English address' => ['/en', 'en', 'yo'],
    'the Yoruba address' => ['/yo', 'yo', 'en'],
]);

it('keeps the visitor on the same page when the language changes', function (string $path, array $expected) {
    app()->instance('request', Request::create($path));

    expect((new Topbar)->languageLinks())->toBe($expected);
})->with([
    'a Yoruba inner page' => ['/yo/about/team', ['en' => 'http://localhost/en/about/team', 'yo' => 'http://localhost/yo/about/team']],
    'an English inner page' => ['/en/contestants/lag-01', ['en' => 'http://localhost/en/contestants/lag-01', 'yo' => 'http://localhost/yo/contestants/lag-01']],
    'a page with no language' => ['/checkout/return', ['en' => 'http://localhost/en/checkout/return', 'yo' => 'http://localhost/yo/checkout/return']],
    'the root' => ['/', ['en' => 'http://localhost/en', 'yo' => 'http://localhost/yo']],
]);

it('speaks Yoruba on the Yoruba page', function () {
    get('/yo')->assertSee('aria-label="Èdè"', false)->assertSee('Yí sí ìrísí dúdú');
});

it('refuses an icon that does not exist', function () {
    new Icon('nothing');
})->throws(InvalidArgumentException::class);
