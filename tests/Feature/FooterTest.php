<?php

use function Pest\Laravel\get;

function footerOf(string $path): string
{
    $html = (string) get($path)->assertOk()->getContent();

    return explode('</footer>', explode('<footer', $html)[1] ?? '')[0];
}

it('lists every page of the menu, under the same groups and in the language of the page', function () {
    $english = footerOf('/en');
    $yoruba = footerOf('/yo');

    foreach (['About', 'The Competition', 'Business', 'More', 'Our Story', 'Rules', 'Past Editions', 'Current Edition', 'Contestants', 'Tickets', 'Apply', 'Sponsorship', 'Services', 'Gallery', 'Blog', 'Login'] as $label) {
        expect($english)->toContain(">$label<");
    }
    expect($yoruba)->toContain('Nípa Wa')->toContain('Àwọn mìíràn')->toContain('Àwòrán');
});

it('links to the same addresses as the main menu', function () {
    $footer = footerOf('/yo');

    foreach (['about', 'rules', 'archive', 'edition', 'contestants', 'tickets', 'business', 'services', 'gallery', 'blog', 'privacy', 'terms'] as $page) {
        expect($footer)->toContain('href="'.url("/yo/$page").'"');
    }
    expect($footer)->toContain('href="'.url('/yo/account/login').'"')->toContain('href="'.url('/yo/account/register').'"');
});

it('gives the contact details, the social links in a new tab, and the year', function () {
    config(['site.contact.email' => 'hello@pageant.test', 'site.contact.phone' => '+234 801 234 5678']);
    $footer = footerOf('/en');

    expect($footer)->toContain('href="mailto:hello@pageant.test"')->toContain('href="tel:+2348012345678"')
        ->toContain('href="https://www.instagram.com/mostbeautifulyorubagirl/"')->toContain('href="https://x.com/MBYG_"')
        ->toContain('© '.now()->year.' The Most Beautiful Yoruba Girl');
    expect(substr_count($footer, 'target="_blank"'))->toBe(3);
    expect(substr_count($footer, 'rel="noopener noreferrer"'))->toBe(3);
});

it('names every social link, and marks the language in use', function () {
    $footer = footerOf('/en');

    expect($footer)->toContain('aria-label="Facebook, opens in a new tab"')
        ->toContain('aria-current="true"')
        ->toContain('hreflang="yo"');
    expect(footerOf('/yo'))->toContain('>Yorùbá</a>');
});

it('names its menu differently from the main menu, so a screen reader hears two different landmarks', function () {
    $html = (string) get('/en')->getContent();

    expect(substr_count($html, '<nav'))->toBe(2);
    $footer = footerOf('/en');
    expect($footer)->toContain('aria-label="Footer menu"');
    expect($footer)->not->toContain('aria-label="Main menu"');
});

it('has the footer once, as the last thing on the page, and a switch for the theme in it', function () {
    $html = (string) get('/en')->getContent();

    expect(substr_count($html, '<footer'))->toBe(1);
    expect(strpos($html, '</main>'))->toBeLessThan((int) strpos($html, '<footer'));
    expect(footerOf('/en'))->toContain('data-to-dark');
});
