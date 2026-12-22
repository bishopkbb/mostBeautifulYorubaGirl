<?php

use function Pest\Laravel\get;

/**
 * @param  array<string, string>  $categories
 * @return list<array<string, mixed>>
 */
function oneEvent(string $tickets = 'available', array $categories = [], bool $sample = false): array
{
    return [['title' => ['en' => 'Finale night', 'yo' => 'Òru ìkẹyìn'], 'starts_at' => '2099-11-18 14:00', 'tickets' => $tickets, 'categories' => $categories, 'venue' => 'Grand Hall', 'placeholder' => $sample]];
}

it('shows the next event with its date and venue, and the three kinds of ticket in order', function () {
    config(['site.events' => oneEvent()]);

    $html = (string) get('/en/tickets')->assertOk()->getContent();

    expect($html)->toContain('Finale night')->toContain('18 November 2099, 14:00')->toContain('Grand Hall');
    $list = explode('Choose a ticket', $html)[1];
    expect(strpos($list, 'General'))->toBeLessThan((int) strpos($list, 'VIP'));
    expect(strpos($list, 'VIP'))->toBeLessThan((int) strpos($list, 'Table'));
    expect(substr_count($html, 'data-ticket='))->toBe(3);
});

it('says only whether a ticket is available or sold out, never how many, and names no price', function () {
    config(['site.events' => oneEvent('available', ['vip' => 'sold_out'])]);

    $html = (string) get('/en/tickets')->getContent();
    $page = strip_tags($html);

    expect(substr_count($html, 'data-available="yes"'))->toBe(2);
    expect(substr_count($html, 'data-available="no"'))->toBe(1);
    expect($page)->toContain('Sold out')->toContain('Price to be announced');
    expect(preg_match('/₦\s?\d|\b(left|remaining|only \d+)\b/i', $page))->toBe(0);
});

it('lets a sold out event close every category, and a category follow its event when it says nothing', function () {
    config(['site.events' => oneEvent('sold_out')]);
    expect(substr_count((string) get('/en/tickets')->getContent(), 'data-available="no"'))->toBe(3);

    config(['site.events' => oneEvent('sold_out', ['general' => 'available'])]);
    $html = (string) get('/en/tickets')->getContent();
    expect(substr_count($html, 'data-available="yes"'))->toBe(1);
    expect(substr_count($html, 'data-available="no"'))->toBe(2);
});

it('offers a buy button that cannot be used yet, only for what is available, with the reason said once', function () {
    config(['site.events' => oneEvent('available', ['table' => 'sold_out'])]);

    $html = (string) get('/en/tickets')->getContent();

    expect(substr_count($html, 'aria-disabled="true"'))->toBe(2);
    expect($html)->not->toMatch('/<a [^>]*>Buy tickets/');
    expect(substr_count($html, 'Online ticket sales will open soon.'))->toBe(1);
});

it('tags a sample date as a sample, and a confirmed one not at all', function () {
    config(['site.events' => oneEvent(sample: true)]);
    get('/en/tickets')->assertSee('Sample date');

    config(['site.events' => oneEvent(sample: false)]);
    get('/en/tickets')->assertDontSee('Sample date');
});

it('lists the events soonest first and drops the ones that have begun', function () {
    config(['site.events' => [
        ['title' => ['en' => 'Later one'], 'starts_at' => '2099-12-01 10:00', 'tickets' => 'available'],
        ['title' => ['en' => 'Over one'], 'starts_at' => '2001-01-01 10:00', 'tickets' => 'available'],
        ['title' => ['en' => 'Sooner one'], 'starts_at' => '2099-03-01 10:00', 'tickets' => 'available'],
    ]]);

    $html = (string) get('/en/tickets')->getContent();

    expect(strpos($html, 'Sooner one'))->toBeLessThan((int) strpos($html, 'Later one'));
    expect($html)->not->toContain('Over one');
    expect($html)->toContain('Venue to be announced');
});

it('says ticket sales will be announced when no event is on sale', function () {
    config(['site.events' => []]);

    $html = (string) get('/en/tickets')->assertOk()->getContent();

    expect($html)->toContain('Ticket sales will be announced soon');
    expect($html)->not->toContain('data-ticket=');
    expect($html)->toContain('How tickets work');
});

it('explains how tickets work from the decisions of the owner, in both languages', function () {
    $english = strip_tags((string) get('/en/tickets')->getContent());
    $yoruba = strip_tags((string) get('/yo/tickets')->getContent());

    foreach (['QR code. Each code works once', 'You do not need an account', 'limit is shown at checkout', 'refunded only if the event is cancelled'] as $rule) {
        expect($english)->toContain($rule);
    }
    foreach (['Bí tíkẹ́ẹ̀tì ṣe ń ṣiṣẹ́', 'O kò nílò àkọọ́lẹ̀', 'Gbogbogbò', 'Ra tíkẹ́ẹ̀tì'] as $word) {
        expect($yoruba)->toContain($word);
    }
});

it('shares its event list with the home page, so the two cannot disagree', function () {
    config(['site.events' => oneEvent()]);

    expect((string) get('/en')->getContent())->toContain('Finale night')->toContain('18 November 2099, 14:00');
    expect((string) get('/en/tickets')->getContent())->toContain('Finale night')->toContain('18 November 2099, 14:00');
});
