<?php

use function Pest\Laravel\get;

it('says in a notice at the top of each legal page that it is a draft for a lawyer, and when it was last updated', function (string $path) {
    $html = (string) get($path)->assertOk()->getContent();

    expect($html)->toContain('Draft for review by a lawyer')->toContain('This is a draft.')->toContain('Last updated: 23 December 2026');
    expect(strpos($html, 'This is a draft.'))->toBeLessThan((int) strpos($html, 'id="tbc-title"'));
})->with(['/en/privacy', '/en/terms']);

it('lists what is still to be confirmed on each page, and invents no law, company or court', function (string $path) {
    $html = (string) get($path)->getContent();
    $page = strip_tags($html);

    expect($page)->toContain('Still to be confirmed');
    expect(preg_match('/\b(NDPA|NDPR|NDPC|Act of 20\d\d|Limited|Ltd|Plc|High Court|Lagos State)\b/', $page))->toBe(0);
    expect($html)->not->toMatch('/\bCEO\b/');
    expect($html)->not->toContain('mbygpageant.com');
})->with(['/en/privacy', '/en/terms']);

it('states the retention periods and the data the decisions of the owner set, and no more', function () {
    $page = strip_tags((string) get('/en/privacy')->getContent());

    foreach ([
        'deleted 90 days after the decision', 'who checked it and when', 'readable for 24 months', 'kept for 7 years', 'within 7 days',
        'phone number and WhatsApp number', 'We do not ask them for a phone number', 'Paystack', 'trusted for 30 days', 'up to 14 days',
        'the contact form opens your own email app',
    ] as $fact) {
        expect($page)->toContain($fact);
    }
});

it('states the rules of voting, tickets and payments as decided, and the limits as changeable', function () {
    $page = strip_tags((string) get('/en/terms')->getContent());

    foreach ([
        'The smallest purchase is ₦500', 'Votes are final', 'no public vote count and no leaderboard', 'up to 10 tickets', 'up to 20 for an event',
        'Each QR code works once', 'refunded only if the event is cancelled', 'All prices are in naira', 'refunded automatically', '18 or over',
    ] as $fact) {
        expect($page)->toContain($fact);
    }
    expect($page)->toContain('The organisers can change these limits');
});

it('numbers the sections in order, builds the contents from them, and ends with the box of open points', function (string $path, int $sections) {
    $html = (string) get($path)->getContent();

    expect(substr_count($html, 'data-toc-section'))->toBe($sections + 1);
    expect(preg_match_all('/<li>\s*<a href="#[a-z]+"/', $html))->toBeGreaterThanOrEqual($sections + 1);
    expect(strrpos($html, 'id="tbc"'))->toBeGreaterThan((int) strrpos($html, 'aria-labelledby="'.($path === '/en/privacy' ? 'choices' : 'fair').'-title"'));
})->with([['/en/privacy', 7], ['/en/terms', 7]]);

it('speaks Yoruba on both pages and keeps the figures', function () {
    $privacy = strip_tags((string) get('/yo/privacy')->getContent());
    $terms = strip_tags((string) get('/yo/terms')->getContent());

    expect($privacy)->toContain('Ìlànà àṣírí')->toContain('Àkọsílẹ̀ àkọ́kọ́ fún àyẹ̀wò agbẹjọ́rò')->toContain('ọjọ́ 90')->toContain('oṣù 24')->toContain('ọdún 7');
    expect($terms)->toContain('Àwọn òfin lílò')->toContain('₦500')->toContain('tó tó 10')->toContain('tó 20');
});

it('is linked from the footer, the contact form and the rules page', function () {
    expect((string) get('/en')->getContent())->toContain('href="'.url('/en/privacy').'"')->toContain('href="'.url('/en/terms').'"');
    expect((string) get('/en/contact')->getContent())->toContain('href="'.url('/en/privacy').'"');
    expect((string) get('/en/rules')->getContent())->toContain('href="'.url('/en/privacy').'"')->toContain('href="'.url('/en/terms').'"');
});
