<?php

use Carbon\CarbonImmutable;

use function Pest\Laravel\get;

/** @return array<string, mixed> */
function eventAt(string $when, string $tickets = 'available', bool $sample = false, string $title = 'Event'): array
{
    return ['title' => ['en' => $title, 'yo' => "$title yo"], 'starts_at' => $when, 'tickets' => $tickets, 'placeholder' => $sample];
}

beforeEach(fn () => CarbonImmutable::setTestNow('2027-01-01 12:00:00'));
afterEach(fn () => CarbonImmutable::setTestNow());

it('lists the events still to come, the soonest first, and drops the ones that have begun', function () {
    config(['site.events' => [
        eventAt('2027-09-01 18:00', title: 'Later'),
        eventAt('2026-05-01 18:00', title: 'Over'),
        eventAt('2027-03-01 18:00', title: 'Sooner'),
    ]]);

    $html = (string) get('/en')->assertOk()->getContent();

    expect(strpos($html, 'Sooner'))->toBeLessThan((int) strpos($html, 'Later'))
        ->and($html)->not->toContain('Over');
});

it('counts down to the first event, measured from the server clock', function () {
    config(['site.events' => [eventAt('2027-03-01 18:00')]]);

    get('/en')->assertSee('data-target="2027-03-01T18:00:00+01:00"', false)->assertSee('data-now="2027-01-01T12:00:00+00:00"', false);
});

it('shows only whether tickets are available, never how many, and a sold out event has no ticket link', function () {
    config(['site.events' => [eventAt('2027-03-01 18:00', 'sold_out', title: 'Closed'), eventAt('2027-04-01 18:00', title: 'Open')]]);

    $html = (string) get('/en')->getContent();
    $section = explode('</section>', explode('aria-labelledby="events-title"', $html)[1])[0];

    expect($section)->toContain('Sold out')->toContain('Tickets available')
        ->and(substr_count($section, 'Get tickets'))->toBe(1)
        ->and(preg_match('/\b(left|remaining|only \d+)\b/i', strip_tags($section)))->toBe(0);
});

it('tags a sample date as a sample, and a confirmed one not at all', function () {
    config(['site.events' => [eventAt('2027-03-01 18:00', sample: true)]]);
    get('/en')->assertSee('Sample date');

    config(['site.events' => [eventAt('2027-03-01 18:00', sample: false)]]);
    get('/en')->assertDontSee('Sample date');
});

it('says the dates will be announced when there is nothing to come', function () {
    config(['site.events' => []]);

    get('/en')->assertSee('The next dates will be announced soon.')->assertDontSee('data-target', false);
});

it('writes the date in the language of the page, with no doubled tone mark and in composed form', function () {
    // December carries the month name with the doubled tone mark in the date library.
    config(['site.events' => [eventAt('2027-12-18 18:00')]]);

    $text = strip_tags((string) get('/yo')->getContent());

    expect($text)->toContain('Ọ̀pẹ̀');
    expect(preg_match('/\x{0300}\x{0300}/u', $text))->toBe(0);
    expect(Normalizer::isNormalized($text, Normalizer::FORM_C))->toBeTrue();
});

it('words every label in both languages', function () {
    config(['site.events' => [eventAt('2027-03-01 18:00')]]);

    get('/yo')->assertSee('Àwọn Ayẹyẹ Tó Ń Bọ̀')->assertSee('Wákàtí')->assertSee('Gba tíkẹ́ẹ̀tì');
});
