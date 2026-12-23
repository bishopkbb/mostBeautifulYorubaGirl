<?php

use function Pest\Laravel\get;

it('shows the editions newest first, each with its number, year and finale photograph', function () {
    $html = (string) get('/en/archive')->assertOk()->getContent();

    expect(strpos($html, 'Sixth edition'))->toBeLessThan((int) strpos($html, 'Fifth edition'));
    expect($html)->toContain('Grand Finale 2026')->toContain('Grand Finale 2025');
    expect($html)->toContain('alt="The 2026 queen with the first and second runners-up on the night of the finale"');
    expect(file_exists(public_path('images/archive-2025.webp')))->toBeTrue();
    expect(file_exists(public_path('images/archive-2025-sm.webp')))->toBeTrue();
});

it('shows four placeholder cards for the editions that have no album yet, in order, with their year and no photograph', function () {
    $html = (string) get('/en/archive')->getContent();
    $section = explode('</section>', explode('aria-labelledby="earlier-title"', $html)[1])[0];

    foreach (['First edition', 'Second edition', 'Third edition', 'Fourth edition'] as $index => $label) {
        expect($section)->toContain($label);
        if ($index > 0) {
            expect(strpos($section, $label))->toBeGreaterThan((int) strpos($section, ['First edition', 'Second edition', 'Third edition'][$index - 1]));
        }
    }
    expect(substr_count($section, 'Winners and photographs coming soon.'))->toBe(4);
    expect($section)->not->toContain('Year to be added');
    expect($section)->not->toContain('<img');
    expect(preg_match_all('/\b(19|20)\d{2}\b/', strip_tags($section), $years))->toBe(4);
    expect($years[0])->toBe(['2021', '2022', '2023', '2024']);
});

it('speaks Yoruba on the Yoruba page', function () {
    get('/yo/archive')->assertSee('Ẹ̀dà kẹfà')->assertSee('Ẹ̀dà àkọ́kọ́')->assertSee('2021')->assertSee('Àwọn olùborí àti àwọn fọ́tò ń bọ̀ láìpẹ́.');
});

it('takes an edition out of the placeholders once it is in the archive', function () {
    config(['site.archive_pending' => [1, 2, 3, 4, 5]]);

    $html = (string) get('/en/archive')->getContent();
    $section = explode('</section>', explode('aria-labelledby="earlier-title"', $html)[1])[0];

    expect($section)->not->toContain('Fifth edition');
    expect(substr_count($section, 'Year to be added'))->toBe(0);
});

it('says the year is to be added for a placeholder whose year is not known', function () {
    config(['site.archive_years' => [1 => 2021, 3 => 2023]]);

    $html = (string) get('/en/archive')->getContent();
    $section = explode('</section>', explode('aria-labelledby="earlier-title"', $html)[1])[0];

    expect(substr_count($section, 'Year to be added'))->toBe(2);
    expect($section)->toContain('2021')->toContain('2023');
    expect($section)->not->toContain('2022');
    expect($section)->not->toContain('2024');
});

it('names the place and the date of the 2025 finale', function () {
    expect((string) get('/en/archive')->getContent())->toContain('30 November 2025 · Jogor Centre, Ibadan');
});

it('names the queen and the runners-up of 2026 with their titles, and the finale date and place', function () {
    $html = (string) get('/en/archive')->assertOk()->getContent();

    expect($html)->toContain('Esther Oluwagbemileke Akinwale')->toContain('Miss Eko');
    expect($html)->toContain('Oluwatoyin Ilerioluwa Ayoola')->toContain('Miss Ekiti');
    expect($html)->toContain('Abiodun Ariyike Oyekunle')->toContain('Miss Oyo');
    expect(strpos($html, 'Esther Oluwagbemileke Akinwale'))->toBeLessThan((int) strpos($html, 'Oluwatoyin Ilerioluwa Ayoola'));
    expect(strpos($html, 'Oluwatoyin Ilerioluwa Ayoola'))->toBeLessThan((int) strpos($html, 'Abiodun Ariyike Oyekunle'));
    expect($html)->toContain('First runner-up')->toContain('Second runner-up');
    expect($html)->toContain('15 November 2026 · De Signature Tower, Jericho, Ibadan');
});

it('names the queen and both runners-up of 2025, and the four other titles of that finale', function () {
    $html = (string) get('/en/archive')->getContent();

    foreach (['Aramide DaSilva', 'Ololade Eniola Oduola', 'Itunu Temilade Owoyomi'] as $word) {
        expect($html)->toContain($word);
    }
    expect($html)->not->toContain('Miss Ikorodu');
    // The states they represented, as the 2026 finale shows them: the queen Miss Eko (Lagos), the first runner-up Miss Oyo.
    expect(strpos($html, 'Aramide DaSilva'))->toBeLessThan((int) strpos($html, 'Miss Eko', (int) strpos($html, 'Aramide DaSilva')));
    expect(strpos($html, 'Ololade Eniola Oduola'))->toBeLessThan((int) strpos($html, 'Miss Oyo', (int) strpos($html, 'Ololade Eniola Oduola')));
    foreach (['Miss Culture' => 'Glory Johnson', 'Miss Tourism' => 'Omonike Ajasin', 'Top Model' => 'Elufunke Awogoke', '5th Princess' => 'Itunu Aremu'] as $title => $name) {
        expect($html)->toContain($title);
        expect($html)->toContain($name);
        expect(strpos($html, $title))->toBeLessThan((int) strpos($html, $name));
    }
    expect(substr_count($html, 'Also crowned'))->toBe(1);
    expect($html)->not->toContain('The runners-up will be added soon.');
});

it('leaves out an empty title instead of printing an empty line', function () {
    $html = (string) get('/en/archive')->getContent();
    $block = explode('Itunu Temilade Owoyomi', $html)[1] ?? '';

    expect(substr($block, 0, 200))->not->toContain('text-[0.85rem] text-ink-muted"></span>');
});

it('names no one unless the consent of the contract is exactly true', function (mixed $consent) {
    config(['site.archive.0.placings.consent' => $consent, 'site.archive.1.placings.consent' => $consent]);

    $html = (string) get('/en/archive')->getContent();

    foreach (['Esther Oluwagbemileke Akinwale', 'Oluwatoyin Ilerioluwa Ayoola', 'Abiodun Ariyike Oyekunle', 'Aramide DaSilva', 'Ololade Eniola Oduola', 'Glory Johnson'] as $name) {
        expect($html)->not->toContain($name);
    }
    expect(substr_count($html, 'The winner’s name will be added soon.'))->toBe(2);
    expect($html)->not->toContain('The runners-up will be added soon.');
})->with(['false' => [false], 'the word yes' => ['yes'], 'one' => [1], 'missing' => [null]]);

it('shows a person only when a name is given, and leaves out a place that is not known', function () {
    config(['site.archive.0.placings.first' => ['name' => ''], 'site.archive.0.placings.second' => null]);

    $html = (string) get('/en/archive')->getContent();

    expect($html)->toContain('Esther Oluwagbemileke Akinwale');
    // Only 2025 still has runners-up to show.
    expect(substr_count($html, 'First runner-up'))->toBe(1);
    expect(substr_count($html, 'Second runner-up'))->toBe(1);
    expect(substr_count($html, 'The runners-up will be added soon.'))->toBe(1);
});

it('links the video of the 2026 results, in a new tab, and only when its address is secure', function () {
    $html = (string) get('/en/archive')->getContent();

    expect($html)->toContain('href="https://www.facebook.com/watch/?v=1147864077727230" target="_blank" rel="noopener"');
    expect($html)->toContain('Watch the results')->toContain('opens in a new tab');
    expect(substr_count($html, 'Watch the results'))->toBe(1);

    config(['site.archive.0.video' => 'http://facebook.example/video']);
    $after = (string) get('/en/archive')->getContent();
    expect($after)->not->toContain('facebook.example');
    expect($after)->not->toContain('Watch the results');
});

it('writes the labels in Yoruba and keeps the names as they are', function () {
    $html = (string) get('/yo/archive')->getContent();

    expect($html)->toContain('Esther Oluwagbemileke Akinwale')->toContain('Ẹni àkọ́kọ́ tó tẹ̀lé olùborí')->toContain('Ẹni kejì tó tẹ̀lé olùborí')->toContain('Wo àbájáde');
    expect($html)->toContain('15 Bélú 2026');
    expect($html)->not->toContain('15 November');
});

it('shows four photographs of each finale, from the gallery, with their descriptions, leading to the gallery', function () {
    $html = (string) get('/en/archive')->getContent();

    expect(substr_count($html, '-sm.webp" alt='))->toBeGreaterThanOrEqual(8);
    expect($html)->toContain('href="'.url('/en/gallery').'"');
    expect($html)->toContain('alt="The crowned queen smiling on stage, a hand raised to her crown"');
});

it('skips an entry of the list that is incomplete instead of breaking the page', function () {
    config(['site.archive' => [['year' => 2024], ['year' => 2026, 'edition' => 6, 'image' => 'part-finale', 'alt' => ['en' => 'Ok']]]]);

    get('/en/archive')->assertOk()->assertSee('Grand Finale 2026')->assertDontSee('Grand Finale 2024');
});
