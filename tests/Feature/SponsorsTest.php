<?php

use function Pest\Laravel\get;

function withLogo(string $name, callable $test): void
{
    $path = public_path("images/sponsors/$name");
    @mkdir(dirname($path), 0777, true);
    copy(public_path('images/logo.webp'), $path);

    try {
        $test();
    } finally {
        unlink($path);
    }
}

it('shows empty slots, never a made-up brand, until a real sponsor is configured', function () {
    $html = (string) get('/en')->assertSee('Our Sponsors and Partners')->getContent();
    $section = explode('</section>', explode('aria-labelledby="sponsors-title"', $html)[1])[0];

    expect(substr_count($section, 'Sponsor logo'))->toBe(16)
        ->and($section)->not->toContain('<img');
});

it('shows a real logo with its name, linked when the address is secure, and the copy for the loop is hidden from assistive tools', function () {
    withLogo('acme.webp', function () {
        config(['site.sponsors' => [['name' => 'Acme', 'logo' => 'images/sponsors/acme.webp', 'url' => 'https://acme.example', 'placeholder' => false]]]);

        $html = (string) get('/en')->getContent();

        expect(substr_count($html, 'src="'.asset('images/sponsors/acme.webp').'"'))->toBe(2)
            ->and($html)->toContain('alt="Acme"')->toContain('href="https://acme.example"')->toContain('rel="noopener"')->toContain('tabindex="-1"')
            ->and(substr_count($html, 'alt=""'))->toBeGreaterThanOrEqual(1);
    });
});

it('drops an insecure address and falls back to a slot when the logo file is missing', function () {
    withLogo('plain.webp', function () {
        config(['site.sponsors' => [
            ['name' => 'Plain', 'logo' => 'images/sponsors/plain.webp', 'url' => 'http://plain.example', 'placeholder' => false],
            ['name' => 'Ghost', 'logo' => 'images/sponsors/ghost.webp', 'url' => 'https://ghost.example', 'placeholder' => false],
        ]]);

        $html = (string) get('/en')->getContent();

        expect($html)->not->toContain('plain.example');
        expect($html)->not->toContain('ghost.example');
        expect($html)->not->toContain('Ghost');
        expect($html)->toContain('alt="Plain"');
        expect($html)->toContain('Sponsor logo');
    });
});

it('invites a business to sponsor, in the language of the page', function () {
    get('/en')->assertSee('Become a sponsor')->assertSee('href="'.url('/en/business').'"', false);
    get('/yo')->assertSee('Di alátìlẹ́yìn')->assertSee('href="'.url('/yo/business').'"', false);
});

it('still invites a sponsor when no strip is configured', function () {
    config(['site.sponsors' => []]);

    get('/en')->assertSee('Become a sponsor')->assertDontSee('class="marquee"', false);
});
