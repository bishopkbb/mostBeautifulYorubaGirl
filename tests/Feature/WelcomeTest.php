<?php

use function Pest\Laravel\get;

it('welcomes the visitor under the hero, in the language of the page', function (string $path, string $lead, string $name) {
    get($path)->assertSee($lead)->assertSee($name)->assertSee('id="welcome-title"', false);
})->with([
    'English' => ['/en', 'Welcome to', 'The Most Beautiful Yoruba Girl'],
    'Yoruba' => ['/yo', 'Káàbọ̀ sí', 'Ọmọbìnrin Yorùbá Tó Lẹ́wà Jùlọ'],
]);

it('marks every moving part of the section for the scroll script, and nothing else is hidden', function () {
    $html = (string) get('/en')->getContent();
    $section = explode('</section>', explode('aria-labelledby="welcome-title"', $html)[1])[0];

    expect(substr_count($section, 'data-scroll'))->toBe(4);
});
