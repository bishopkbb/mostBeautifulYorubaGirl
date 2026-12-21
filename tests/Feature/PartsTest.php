<?php

use function Pest\Laravel\get;

it('shows the three parts of the pageant in order, in the language of the page', function (string $path, array $titles) {
    $html = (string) get($path)->assertOk()->assertSee('id="parts-title"', false)->getContent();
    $at = [];

    /** @var list<string> $titles */
    foreach ($titles as $title) {
        $at[] = strpos($html, $title);
    }

    expect($at)->each->toBeInt()
        ->and($at)->toBe(collect($at)->sort()->values()->all());
})->with([
    'English' => ['/en', ['Register and Audition', 'Camp and Culture', 'The Grand Finale']],
    'Yoruba' => ['/yo', ['Forúkọ sílẹ̀ àti Ìdánwò', 'Àgọ́ àti Àṣà', 'Ayẹyẹ Ìkẹyìn Ńlá']],
]);

it('sends each part to its page under the language of the visitor', function () {
    get('/yo')->assertSee('href="'.url('/yo/rules').'"', false)->assertSee('href="'.url('/yo/about').'"', false)->assertSee('href="'.url('/yo/tickets').'"', false);
});

it('describes each photograph and has both sizes on disk', function () {
    $html = (string) get('/en')->getContent();

    foreach (['part-register', 'part-culture', 'part-finale'] as $name) {
        expect($html)->toContain("$name-sm.webp 500w")
            ->and(file_exists(public_path("images/$name.webp")))->toBeTrue()
            ->and(file_exists(public_path("images/$name-sm.webp")))->toBeTrue();
    }
    expect($html)->toContain('alt="Contestants in Yoruba dress and sashes')
        ->toContain('alt="A performer kneeling in a spotlight')
        ->toContain('alt="The crowned queen with the two runners-up');
});
