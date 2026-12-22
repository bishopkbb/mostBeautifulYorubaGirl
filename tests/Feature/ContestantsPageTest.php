<?php

use function Pest\Laravel\get;

/** @return list<array<string, mixed>> */
function twoContestants(bool $sample = false): array
{
    return [
        ['sequence' => 1, 'state' => 'lag', 'image' => 'contestant-lag', 'sample' => $sample],
        ['sequence' => 2, 'state' => 'oyo', 'image' => 'contestant-oyo', 'sample' => $sample],
    ];
}

it('shows every contestant with her number and state, by state name and then number', function () {
    $html = (string) get('/en/contestants')->assertOk()->getContent();
    preg_match_all('/data-contestant data-state="([a-z]+)"/', $html, $states);
    preg_match_all('/tracking-\[0\.22em\] text-gold-bright">(MBYG-\d{4}-\d{3})</', $html, $codes);

    expect($states[1])->toBe(['eki', 'kwa', 'lag', 'osu', 'oyo']);
    expect($codes[1])->toBe(['MBYG-2027-004', 'MBYG-2027-005', 'MBYG-2027-001', 'MBYG-2027-003', 'MBYG-2027-002']);
});

it('has one contestant of each state, so no state shows twice', function () {
    $states = [];

    foreach (config()->array('site.contestants') as $entry) {
        assert(is_array($entry) && is_string($entry['state']));
        $states[] = $entry['state'];
    }

    expect($states)->toBe(array_values(array_unique($states)));
});

it('makes the number from the year of the edition and her place in the order of approval', function () {
    config(['site.contestants_year' => 2031, 'site.contestants' => twoContestants()]);

    $html = (string) get('/en/contestants')->getContent();

    expect($html)->toContain('MBYG-2031-001')->toContain('MBYG-2031-002');
    expect($html)->not->toContain('MBYG-2027');
});

it('offers a choice of state with All states first, and the states in order of their names', function () {
    $html = (string) get('/en/contestants')->getContent();
    preg_match_all('/data-state-button data-state="([a-z]+)"/', $html, $buttons);

    expect($buttons[1])->toBe(['all', 'eki', 'kwa', 'lag', 'osu', 'oyo']);
    expect($html)->toContain('All states')->toContain('data-summary="Showing :shown of :total contestants"');
});

it('names the states in Yoruba on the Yoruba page', function () {
    $html = (string) get('/yo/contestants')->assertOk()->getContent();

    foreach (['Èkó', 'Ọ̀yọ́', 'Ọ̀ṣun', 'Èkìtì', 'Gbogbo ìpínlẹ̀'] as $word) {
        expect($html)->toContain($word);
    }
});

it('never shows a vote count, rank or score, and says its entries are samples while they are', function () {
    $html = (string) get('/en/contestants')->getContent();
    $list = explode('</ul>', explode('<ul class="mt-10', $html)[1])[0];

    expect(preg_match('/vote|votes|rank|score|leaderboard|\d+\s*%/i', strip_tags($list)))->toBe(0);
    expect($html)->toContain('These are sample entries.');

    config(['site.contestants' => twoContestants(sample: false)]);
    expect((string) get('/en/contestants')->getContent())->not->toContain('These are sample entries.');
});

it('says the contestants will appear here, and offers no filter, when there are none', function () {
    config(['site.contestants' => []]);

    $html = (string) get('/en/contestants')->assertOk()->getContent();

    expect($html)->toContain('The contestants will appear here');
    expect($html)->not->toContain('data-state-button');
    expect($html)->toContain('href="'.url('/en/edition').'"')->toContain('href="'.url('/en/rules').'"');
});

it('skips an entry that is incomplete instead of breaking the page', function () {
    config(['site.contestants' => [...twoContestants(), ['sequence' => 9], ['state' => 'osu'], 'not an entry']]);

    $html = (string) get('/en/contestants')->assertOk()->getContent();

    expect(substr_count($html, 'data-contestant'))->toBe(2);
});

it('feeds the first four cards of the home page from the same list', function () {
    $more = [
        ['sequence' => 3, 'state' => 'osu', 'image' => 'contestant-osu', 'sample' => true],
        ['sequence' => 4, 'state' => 'eki', 'image' => 'contestant-eki', 'sample' => true],
        ['sequence' => 5, 'state' => 'kwa', 'image' => 'contestant-kwa', 'sample' => true],
    ];
    config(['site.contestants' => [...twoContestants(), ...$more]]);

    $home = (string) get('/en')->getContent();

    foreach (['MBYG-2027-001', 'MBYG-2027-002', 'MBYG-2027-003', 'MBYG-2027-004'] as $code) {
        expect($home)->toContain($code);
    }
    expect($home)->not->toContain('MBYG-2027-005');
});

it('has both sizes of every contestant picture on disk, and a description for each', function () {
    $html = (string) get('/en/contestants')->getContent();

    foreach (config()->array('site.contestants') as $entry) {
        assert(is_array($entry) && is_string($entry['image']));

        expect(file_exists(public_path("images/{$entry['image']}.webp")))->toBeTrue();
        expect(file_exists(public_path("images/{$entry['image']}-sm.webp")))->toBeTrue();
    }
    expect(substr_count($html, 'in a Yoruba outfit and her state sash"'))->toBe(5);
});
