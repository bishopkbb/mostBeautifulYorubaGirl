<?php

use function Pest\Laravel\get;

it('introduces the contestants and links to all of them, in the language of the page', function (string $path, string $title, string $all, string $list) {
    get($path)->assertSee($title)->assertSee($all)->assertSee('href="'.url($list).'"', false)->assertSee('id="contestants-title"', false);
})->with([
    'English' => ['/en', 'Meet the Contestants', 'See all contestants', '/en/contestants'],
    'Yoruba' => ['/yo', 'Pàdé Àwọn Olùdíje', 'Wo gbogbo àwọn olùdíje', '/yo/contestants'],
]);

it('shows four cards with a number and a state, and the states in Yoruba on the Yoruba page', function () {
    $english = (string) get('/en')->getContent();
    $yoruba = (string) get('/yo')->getContent();

    foreach (['MBYG-2027-001', 'MBYG-2027-002', 'MBYG-2027-003', 'MBYG-2027-004'] as $number) {
        expect($english)->toContain($number)->and($yoruba)->toContain($number);
    }
    expect($english)->toContain('alt="Miss Lagos in a Yoruba outfit and her state sash"')
        ->and($yoruba)->toContain('Èkó')->toContain('Ọ̀ṣun');
});

it('never shows a vote count or a ranking on the cards (D-11)', function () {
    $html = (string) get('/en')->getContent();
    $section = explode('</section>', explode('aria-labelledby="contestants-title"', $html)[1])[0];

    expect(preg_match('/vote|votes|rank|score|#\d|\b\d{2,}\s*%/i', strip_tags($section)))->toBe(0);
});

it('has both sizes of every card photograph on disk', function () {
    foreach (['lag', 'oyo', 'osu', 'eki'] as $state) {
        expect(file_exists(public_path("images/contestant-$state.webp")))->toBeTrue()
            ->and(file_exists(public_path("images/contestant-$state-sm.webp")))->toBeTrue();
    }
});
