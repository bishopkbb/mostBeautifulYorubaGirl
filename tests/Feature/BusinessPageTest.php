<?php

use function Pest\Laravel\get;

it('says why to partner and the five ways to do so, in order', function () {
    $html = (string) get('/en/business')->assertOk()->getContent();

    foreach (['Rooted in Yoruba culture', 'A finale every year', 'Young women from the Yoruba-speaking states', 'Seen on the night and online'] as $reason) {
        expect($html)->toContain($reason);
    }
    $ways = ['Event partner', 'Programme partner', 'Media partner', 'In-kind partner', 'Community partner'];
    foreach ($ways as $index => $way) {
        expect($html)->toContain($way);
        if ($index > 0) {
            expect(strpos($html, $way))->toBeGreaterThan((int) strpos($html, $ways[$index - 1]));
        }
    }
});

it('names no package, price, sponsor, number of followers or guaranteed benefit, and says the packages are still to come', function () {
    $html = (string) get('/en/business')->getContent();
    $page = strip_tags($html);

    expect($page)->toContain('To be confirmed')->toContain('Packages and rates')->toContain('They will be shared with you when you enquire.');
    expect(preg_match('/₦|\bNGN\b|\bUSD\b|\$\s?\d|\b(gold|silver|bronze|platinum)\b|\bfollowers\b|\b\d+\s?(%|k\b|million)/i', $page))->toBe(0);
    expect(substr_count($html, 'Sponsor logo'))->toBeGreaterThanOrEqual(8);
});

it('does not invite a visitor of the sponsorship page to the sponsorship page', function () {
    expect((string) get('/en/business')->getContent())->not->toContain('Become a sponsor');
    expect((string) get('/en')->getContent())->toContain('Become a sponsor');
});

it('says only what is known: six editions and the latest finale in Ibadan on 15 November 2026', function () {
    $page = strip_tags((string) get('/en/business')->getContent());

    expect($page)->toContain('Six editions so far')->toContain('15 November 2026');
});

it('leads to the enquiry and gives the official email and phone, without the word CEO', function () {
    $html = (string) get('/en/business')->getContent();

    expect($html)->toContain('href="'.url('/en/contact').'"');
    expect($html)->toContain('href="mailto:mostbeautifulyorubagirl@gmail.com"')->toContain('href="tel:+2348063983721"');
    expect($html)->not->toMatch('/\bCEO\b/');
});

it('speaks Yoruba on the Yoruba page', function () {
    $html = strip_tags((string) get('/yo/business')->getContent());

    expect($html)->toContain('Ẹ darapọ̀ mọ́ wa')->toContain('Àwọn ọ̀nà láti darapọ̀')->toContain('Àwọn àpò àti iye owó')->toContain('Béèrè');
});
