<?php

use function Pest\Laravel\get;

it('states the rules the organisers have decided, in English and in Yoruba', function () {
    $english = strip_tags((string) get('/en/rules')->getContent());
    $yoruba = strip_tags((string) get('/yo/rules')->getContent());

    foreach (['Yoruba-speaking states of Nigeria', 'between 18 and 28 years old', 'You are not married', 'secondary school certificate', 'up to two representatives', 'MBYG-2027-001', 'Votes are final', 'no live count and no leaderboard', 'refunded only if the event is cancelled', 'deleted 90 days after', 'within 7 days'] as $rule) {
        expect($english)->toContain($rule);
    }
    foreach (['ìpínlẹ̀ tí wọ́n ń sọ Yorùbá', '18 sí 28', 'MBYG-2027-001', 'Ìbò jẹ́ ìkẹyìn', 'ọjọ́ 90', 'ọjọ́ 7'] as $rule) {
        expect($yoruba)->toContain($rule);
    }
});

it('lists the sections in order, and every link of the contents lands on a section of the page', function () {
    $html = (string) get('/en/rules')->getContent();
    preg_match_all('/<a href="#([a-z]+)"/', $html, $links);
    preg_match_all('/<section id="([a-z]+)"/', $html, $sections);

    expect(array_values(array_diff($links[1], ['main'])))->toBe(['who', 'register', 'number', 'stages', 'voting', 'tickets', 'windows', 'information', 'tbc']);
    expect($sections[1])->toBe(array_values(array_diff($links[1], ['main'])));
});

it('names no amount of money except the smallest purchase that the owner decided, and says the fee is still to be confirmed', function () {
    $text = strip_tags((string) get('/en/rules')->getContent());

    expect(preg_match_all('/₦\s?[\d,]+/u', $text, $amounts))->toBe(1);
    expect($amounts[0])->toBe(['₦500']);
    expect($text)->toContain('Still to be confirmed')->toContain('The registration fee for 2027 (it was N5,000 in 2025)')->toContain('stay the same for 2027')->toContain('The prizes');
});

it('numbers the registration steps in order', function () {
    $html = (string) get('/en/rules')->getContent();

    expect(strpos($html, 'Create your account'))->toBeLessThan((int) strpos($html, 'Fill in the online form'));
    expect(strpos($html, 'Fill in the online form'))->toBeLessThan((int) strpos($html, 'Pay the registration fee'));
    expect(strpos($html, 'Pay the registration fee'))->toBeLessThan((int) strpos($html, 'you receive your number'));
});

it('links to the current edition, the privacy policy and the terms of use under the language of the page', function () {
    $html = (string) get('/yo/rules')->getContent();

    foreach (['/yo/edition', '/yo/privacy', '/yo/terms'] as $path) {
        expect($html)->toContain('href="'.url($path).'"');
    }
});
