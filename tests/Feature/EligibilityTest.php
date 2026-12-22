<?php

use function Pest\Laravel\get;

it('says who can take part in the language of the page, and sends the reader to the rules', function (string $path, string $title, string $link, string $rules, string $state) {
    get($path)->assertSee($title)->assertSee($state)->assertSee($link)->assertSee('href="'.url($rules).'"', false)->assertSee('id="eligibility-title"', false);
})->with([
    'English' => ['/en', 'Who Can Take Part', 'Read the rules', '/en/rules', 'Yoruba-speaking states of Nigeria'],
    'Yoruba' => ['/yo', 'Ẹni Tó Lè Kópa', 'Ka ìlànà ìdíje', '/yo/rules', 'ìpínlẹ̀ tí wọ́n ń sọ Yorùbá ní Nàìjíríà'],
]);

it('sets no age, date or fee that the owner has not confirmed', function () {
    $words = strip_tags((string) get('/en')->getContent());
    $section = explode('Who Can Take Part', $words)[1] ?? '';
    $section = explode('Read the rules', $section)[0];

    expect(preg_match('/\d/', $section))->toBe(0);
});
