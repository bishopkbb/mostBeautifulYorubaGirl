<?php

use function Pest\Laravel\get;

it('tells the story in English and in Yoruba', function () {
    get('/en/about')->assertSee('A stage for Yoruba culture')->assertSee('What we believe')->assertSee('What we stand for')->assertSee('Be part of the story');
    get('/yo/about')->assertSee('Ìpele fún àṣà Yorùbá')->assertSee('Ohun tí a gbàgbọ́')->assertSee('Ohun tí a dúró fún')->assertSee('Jẹ́ apá kan ìtàn náà');
});

it('names three pillars, in order, the third from the pageant’s stated design', function () {
    $html = (string) get('/en/about')->getContent();

    expect(strpos($html, 'Cultural heritage'))->toBeLessThan((int) strpos($html, 'Empowering women'));
    expect(strpos($html, 'Empowering women'))->toBeLessThan((int) strpos($html, 'A better world'));
    expect($html)->toContain('Sustainable Development Goals');
});

it('names the Convener and sends the reader to her message, to the team, to the edition and to the rules', function () {
    $html = (string) get('/en/about')->getContent();

    foreach (['/en#convener', '/en/contact', '/en/edition', '/en/rules'] as $path) {
        expect($html)->toContain('href="'.url($path === '/en#convener' ? '/en' : $path).($path === '/en#convener' ? '#convener' : '').'"');
    }
    expect($html)->toContain('Queen Mide Adeleke, also known as the Queen Mother');
    expect(get('/en')->getContent())->toContain('id="convener"');
});

it('claims no founding year, number of contestants or other figure the owner has not given', function () {
    // The faint 01, 02 and 03 above the pillars are decoration, not figures.
    $text = strip_tags((string) preg_replace('/<p aria-hidden="true"[^>]*>.*?<\/p>/s', '', (string) get('/en/about')->getContent()));
    $body = explode('A stage for Yoruba culture', $text, 2)[1] ?? '';
    $body = explode('Take part as a contestant', $body)[0];

    // "sixth" is written out because the edition number is known from the album titles; a digit would be a new fact.
    expect(preg_match('/\d/', $body))->toBe(0);
    expect($body)->toContain('sixth edition');
});

it('has a decorative hero picture that screen readers skip, in two sizes', function () {
    $html = (string) get('/en/about')->getContent();

    expect($html)->toContain('page-about-sm.webp 960w');
    expect(preg_match('/<img[^>]*page-about\.webp[^>]*alt=""/s', $html))->toBe(1);
    expect(file_exists(public_path('images/page-about.webp')))->toBeTrue();
    expect(file_exists(public_path('images/page-about-sm.webp')))->toBeTrue();
});
