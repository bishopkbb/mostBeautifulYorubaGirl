<?php

use App\View\Components\Navbar;
use Illuminate\Http\Request;

use function Pest\Laravel\get;

/** @return list<array{label: string, url: string, current: bool, children: list<array{label: string, url: string, current: bool}>}> */
function menuAt(string $path, string $locale = 'en'): array
{
    app()->setLocale($locale);
    app()->instance('request', Request::create($path));

    return (new Navbar)->items();
}

it('groups the pages like the model: three dropdowns, then Gallery and Blog', function () {
    $menu = menuAt('/en');

    expect(array_column($menu, 'label'))->toBe(['About', 'The Competition', 'Business', 'Gallery', 'Blog'])
        ->and(array_column($menu[0]['children'], 'label'))->toBe(['Our Story', 'Rules', 'Past Editions'])
        ->and(array_column($menu[1]['children'], 'label'))->toBe(['Current Edition', 'Contestants', 'Tickets', 'Apply'])
        ->and(array_column($menu[2]['children'], 'label'))->toBe(['Sponsorship', 'Services'])
        ->and($menu[3]['children'])->toBe([])
        ->and($menu[4]['children'])->toBe([]);
});

it('links each page under the language of the visitor, and Apply to the account area', function () {
    $menu = menuAt('/yo', 'yo');

    expect(array_column($menu[0]['children'], 'url'))->toBe([url('/yo/about'), url('/yo/rules'), url('/yo/archive')])
        ->and($menu[1]['children'][3]['url'])->toBe(url('/yo/account/register'))
        ->and($menu[3]['url'])->toBe(url('/yo/gallery'))
        ->and($menu[4]['url'])->toBe(url('/yo/blog'));
});

it('speaks Yoruba on the Yoruba page', function () {
    expect(array_column(menuAt('/yo', 'yo'), 'label'))->toBe(['Nípa Wa', 'Ìdíje', 'Òwò', 'Àwòrán', 'Ìròyìn']);
});

it('marks the page the visitor is on, and the group that holds it', function (string $path, ?string $group, ?string $page) {
    $menu = menuAt($path);
    $groups = array_column(array_filter($menu, fn (array $entry) => $entry['current']), 'label');
    $pages = [];

    foreach ($menu as $entry) {
        $pages = [...$pages, ...array_column(array_filter($entry['children'], fn (array $child) => $child['current']), 'label')];
    }

    expect($groups)->toBe($group === null ? [] : [$group])
        ->and($pages)->toBe($page === null || $page === $group ? [] : [$page]);
})->with([
    'the root' => ['/', null, null],
    'the home page' => ['/en', null, null],
    'a page of a group' => ['/en/about', 'About', 'Our Story'],
    'a page below a page' => ['/yo/contestants/lag-01', 'The Competition', 'Contestants'],
    'a page with no group' => ['/en/blog/first-post', 'Blog', 'Blog'],
    'a page that only starts like one' => ['/en/aboutish', null, null],
    'a page that is not in the menu' => ['/en/terms', null, null],
]);

it('keeps the visitor on the same page when the language changes', function (string $path, array $expected) {
    app()->instance('request', Request::create($path));

    expect((new Navbar)->languageLinks())->toBe($expected);
})->with([
    'a Yoruba inner page' => ['/yo/about/team', ['en' => 'http://localhost/en/about/team', 'yo' => 'http://localhost/yo/about/team']],
    'an English inner page' => ['/en/contestants/lag-01', ['en' => 'http://localhost/en/contestants/lag-01', 'yo' => 'http://localhost/yo/contestants/lag-01']],
    'a page with no language' => ['/checkout/return', ['en' => 'http://localhost/en/checkout/return', 'yo' => 'http://localhost/yo/checkout/return']],
    'the root' => ['/', ['en' => 'http://localhost/en', 'yo' => 'http://localhost/yo']],
]);

it('links to each language, marks the one in use, and sends visitors to sign in or register', function (string $path, string $current) {
    $html = (string) get($path)->assertOk()->getContent();

    expect($html)->toContain('href="'.url('/en').'"')->toContain('href="'.url('/yo').'"')
        ->toContain('href="'.url("/$current/account/login").'"')->toContain('href="'.url("/$current/account/register").'"')
        ->toMatch("/lang=\"$current\"\\s+hreflang=\"$current\"\\s+aria-current=\"true\"/");
})->with([
    'the root is English' => ['/', 'en'],
    'the English address' => ['/en', 'en'],
    'the Yoruba address' => ['/yo', 'yo'],
]);

it('puts the contact details and every social link in the phone panel, opening in a new tab', function () {
    config(['site.contact.email' => 'hello@pageant.test', 'site.contact.phone' => '+234 801 234 5678']);
    // Only the header and its phone panel: the page below has other links that open in a new tab.
    $html = explode('</dialog>', (string) get('/en')->assertOk()->getContent())[0];

    expect($html)->toContain('href="mailto:hello@pageant.test"')->toContain('href="tel:+2348012345678"')
        ->toContain('href="https://www.instagram.com/mostbeautifulyorubagirl/"')
        ->toContain('href="https://www.facebook.com/officialmbygpageant"')
        ->toContain('href="https://x.com/MBYG_"')
        ->and(substr_count($html, 'rel="noopener noreferrer"'))->toBe(3)
        ->and(substr_count($html, 'target="_blank"'))->toBe(3);
});

it('names each social link for a screen reader, in both languages', function () {
    get('/en')->assertSee('aria-label="Facebook, opens in a new tab"', false);
    get('/yo')->assertSee('aria-label="X, yóò ṣí nínú táàbù tuntun"', false);
});

it('starts clear over a page that has a hero and solid on other pages', function () {
    expect((string) get('/en')->getContent())->toContain('data-overlay="true"')->toContain('data-state="clear"');
    expect((string) view('components.navbar', ['items' => [], 'languages' => [], 'languageNames' => [], 'socials' => [], 'home' => '/', 'login' => '/', 'contact' => '/', 'onContact' => false, 'overlay' => false])->render())
        ->toContain('data-overlay="false"')->toContain('data-state="solid"');
});

it('names the menu for screen readers and links the brand to the home page of the language', function () {
    expect((string) get('/yo')->getContent())->toContain('aria-label="Àtòjọ pàtàkì"')->toContain('href="'.url('/yo').'"');
});

it('keeps the bar calm: only the other language, the theme switch and Contact us on the right, and no Login', function (string $path, string $other) {
    // From the opening of the header, so the language alternates in the page head are not counted as links in the bar.
    $bar = explode('<dialog', explode('<header', (string) get($path)->getContent())[1])[0];

    expect($bar)->not->toContain('account/login')
        ->and($bar)->toContain('href="'.url("$path/contact").'"')
        ->and(substr_count($bar, 'hreflang='))->toBe(1)
        ->and($bar)->toContain("hreflang=\"$other\"");
})->with([
    'English' => ['/en', 'yo'],
    'Yoruba' => ['/yo', 'en'],
]);

it('shows each language by its own name, so what is seen is also what is spoken', function () {
    get('/en')->assertSee('>Yorùbá</a>', false);
    get('/yo')->assertSee('>English</a>', false);
});
