<?php

use function Pest\Laravel\get;

/**
 * Every inner page of the site that needs only its view. Add a page here when it is built and it gets all the checks below.
 *
 * @return array<string, array{string, string, string}>
 */
function innerPages(): array
{
    return [
        'Our Story' => ['about', 'Our Story', 'Ìtàn Wa'],
        'The Rules' => ['rules', 'The Rules', 'Àwọn Òfin'],
        'Past Editions' => ['archive', 'Past Editions', 'Àwọn Ìdíje Àtẹ̀yìnwá'],
        'Contestants' => ['contestants', 'The contestants', 'Àwọn olùdíje'],
        'Tickets' => ['tickets', 'Tickets', 'Tíkẹ́ẹ̀tì'],
        'Gallery' => ['gallery', 'Gallery', 'Àwọn Àwòrán'],
        'Blog' => ['blog', 'News and stories', 'Ìròyìn àti ìtàn'],
        'Sponsorship' => ['business', 'Partner with us', 'Ẹ darapọ̀ mọ́ wa'],
        'Privacy' => ['privacy', 'Privacy policy', 'Ìlànà àṣírí'],
        'Terms' => ['terms', 'Terms of use', 'Àwọn òfin lílò'],
        'Contact' => ['contact', 'Get in touch', 'Kàn sí wa'],
        'Services' => ['services', 'What we offer our partners', 'Ohun tí a fi fún àwọn alábàáṣiṣẹ́pọ̀ wa'],
    ];
}

/** @return array<string, array{string}> */
function innerSlugs(): array
{
    $slugs = [];

    foreach (innerPages() as $name => $page) {
        $slugs[$name] = [$page[0]];
    }

    return $slugs;
}

it('serves every inner page in both languages with one top heading and the site around it', function (string $slug, string $english, string $yoruba) {
    foreach (['en' => $english, 'yo' => $yoruba] as $locale => $eyebrow) {
        $html = (string) get("/$locale/$slug")->assertOk()->getContent();

        expect(substr_count($html, '<h1'))->toBe(1);
        expect($html)->toContain('<html lang="'.$locale.'"');
        expect($html)->toContain('<link rel="canonical" href="'.url("/$locale/$slug").'">');
        expect($html)->toContain('hreflang="yo" href="'.url("/yo/$slug").'"');
        expect($html)->toContain('hreflang="en" href="'.url("/en/$slug").'"');
        expect($html)->toContain($locale === 'en' ? 'Skip to the main content' : 'Fò lọ sí àkóónú pàtàkì');
        expect($html)->toContain('<footer');
        expect($html)->toContain($eyebrow);
    }
})->with(innerPages());

it('gives each inner page its own title and description, and never the home page ones', function (string $slug) {
    $home = (string) get('/en')->getContent();
    $page = (string) get("/en/$slug")->getContent();

    preg_match('/<title>(.*?)<\/title>/', $home, $homeTitle);
    preg_match('/<title>(.*?)<\/title>/', $page, $pageTitle);
    preg_match('/<meta name="description" content="([^"]*)"/', $page, $description);

    expect($pageTitle[1] ?? '')->not->toBe($homeTitle[1] ?? '');
    expect(mb_strlen($description[1] ?? ''))->toBeGreaterThan(60)->toBeLessThanOrEqual(170);
})->with(innerSlugs());

it('marks its page in the menu as the current one', function (string $slug) {
    expect((string) get("/en/$slug")->getContent())->toMatch('/href="[^"]*\/en\/'.$slug.'"[^>]*aria-current="page"/');
})->with(innerSlugs());

it('does not serve a page under a language that does not exist', function () {
    get('/fr/about')->assertNotFound();
});
