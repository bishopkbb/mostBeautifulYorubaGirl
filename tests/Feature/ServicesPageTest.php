<?php

use function Pest\Laravel\get;

it('lists the six ways to take part, in order, each with where it was seen', function () {
    $html = (string) get('/en/services')->assertOk()->getContent();
    $ways = ['A stand at the grand finale', 'A showcase at the Afro-Arts Gala', 'A performance on the night', 'Dressing and styling the contestants', 'Media coverage', 'Running the event'];

    foreach ($ways as $index => $way) {
        expect($html)->toContain($way);
        if ($index > 0) {
            expect(strpos($html, $way))->toBeGreaterThan((int) strpos($html, $ways[$index - 1]));
        }
    }
    expect(substr_count($html, 'Seen at'))->toBe(6);
    expect($html)->toContain('with one vendor for each category')->toContain('Afro-Arts Gala 1.0, September 2026');
});

it('names no price, no deadline, no brand and no booking number, and says booking and rates are still to come', function () {
    $html = (string) get('/en/services')->getContent();
    $page = strip_tags($html);

    expect($page)->toContain('To be confirmed')->toContain('Booking and rates')->toContain('They will be shared with you when you enquire.');
    expect(preg_match('/₦|\bNGN\b|\bUSD\b|\$\s?\d|\b\d{4} \d{3} \d{4}\b|\b0[789]\d{9}\b/', $page))->toBe(0);
    expect($html)->not->toMatch('/\bCEO\b/');
    expect($html)->not->toContain('mbygpageant.com');
});

it('leads to the enquiry and to the sponsorship page, with the official email and phone', function () {
    $html = (string) get('/en/services')->getContent();

    expect($html)->toContain('href="'.url('/en/contact').'"')->toContain('href="'.url('/en/business').'"');
    expect($html)->toContain('href="mailto:mostbeautifulyorubagirl@gmail.com"')->toContain('href="tel:+2348063983721"');
});

it('has a cover of its own, different from the other pages', function () {
    expect(file_exists(public_path('images/page-services.webp')))->toBeTrue();
    expect(file_exists(public_path('images/page-services-sm.webp')))->toBeTrue();
    expect((string) get('/en/services')->getContent())->toContain('images/page-services-sm.webp');
});

it('speaks Yoruba on the Yoruba page', function () {
    $page = strip_tags((string) get('/yo/services')->getContent());

    expect($page)->toContain('Ohun tí a fi fún àwọn alábàáṣiṣẹ́pọ̀ wa')->toContain('Àwọn ọ̀nà láti kópa')->toContain('Ìforúkọsílẹ̀ àti iye owó')->toContain('A rí i ní');
});
