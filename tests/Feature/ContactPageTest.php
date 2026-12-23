<?php

use function Pest\Laravel\get;

it('gives the official email and phone as links, and the three social pages in a new tab', function () {
    $html = (string) get('/en/contact')->assertOk()->getContent();
    $details = explode('</section>', explode('aria-labelledby="details-title"', $html)[1])[0];

    expect($details)->toContain('href="mailto:mostbeautifulyorubagirl@gmail.com"')->toContain('href="tel:+2348063983721"');
    expect($details)->toContain('href="https://www.instagram.com/mostbeautifulyorubagirl/"')->toContain('href="https://www.facebook.com/officialmbygpageant"')->toContain('href="https://x.com/MBYG_"');
    expect(substr_count($details, 'target="_blank" rel="noopener"'))->toBe(3);
});

it('says the address and the opening hours are to be confirmed and holds the place of a map, and invents neither', function () {
    $page = strip_tags((string) get('/en/contact')->getContent());

    expect(substr_count($page, 'To be confirmed'))->toBe(2);
    expect($page)->toContain('Map to be added');
    expect(preg_match('/\b(Mon|Tue|Wed|Thu|Fri|Sat|Sun)[a-z]*\b.*\d{1,2}\s?(am|pm)|\bP\.?O\.? Box\b|\bRoad\b|\bStreet\b/i', $page))->toBe(0);
});

it('offers an enquiry form with every field named, labelled and the right type, shown only to scripts', function () {
    $html = (string) get('/en/contact')->getContent();

    expect($html)->toMatch('/<form x-data="contactForm" hidden x-bind:hidden="waiting"/');
    expect($html)->toContain('data-mailto="mostbeautifulyorubagirl@gmail.com"');
    foreach (['contact-topic' => 'topic', 'contact-name' => 'name', 'contact-email' => 'email', 'contact-message' => 'message'] as $id => $name) {
        expect($html)->toContain('for="'.$id.'"')->toContain('id="'.$id.'" name="'.$name.'"');
    }
    expect($html)->toContain('type="email" autocomplete="email" required')->toContain('autocomplete="name" required');
    expect(substr_count($html, '<option '))->toBe(6);
    expect($html)->not->toContain('method="post"');
    expect($html)->not->toContain('action=');
});

it('says plainly that the form hands the message to the email app and that sending from the page comes later', function () {
    $page = strip_tags((string) get('/en/contact')->getContent());

    expect($page)->toContain('your own email app opens with the message ready to go to us');
    expect($page)->toContain('Sending from this page will come with the dashboard.');
    expect($page)->toContain('We use what you write only to answer you.');
});

it('links the privacy policy and the pages that lead here', function () {
    $html = (string) get('/en/contact')->getContent();

    expect($html)->toContain('href="'.url('/en/privacy').'"');
    foreach (['/en/business', '/en/services', '/en/archive'] as $path) {
        expect((string) get($path)->getContent())->toContain('href="'.url('/en/contact').'"');
    }
});

it('marks the Contact us button as the current page here and nowhere else', function () {
    expect((string) get('/en/contact')->getContent())->toMatch('/href="[^"]*\/en\/contact"\s+aria-current="page"/');
    expect((string) get('/en/about')->getContent())->not->toMatch('/href="[^"]*\/en\/contact"\s+aria-current/');
});

it('speaks Yoruba on the Yoruba page', function () {
    $page = strip_tags((string) get('/yo/contact')->getContent());

    expect($page)->toContain('Kàn sí wa')->toContain('Bí a ṣe lè kàn sí wa')->toContain('Fi ìbéèrè ránṣẹ́')->toContain('Ṣí ìṣàmúlò ímeèlì mi');
});
