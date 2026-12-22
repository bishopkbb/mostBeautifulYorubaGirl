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

it('shows four placeholder cards for the editions that have no album yet, in order, with no photograph and no year', function () {
    $html = (string) get('/en/archive')->getContent();
    $section = explode('</section>', explode('aria-labelledby="earlier-title"', $html)[1])[0];

    foreach (['First edition', 'Second edition', 'Third edition', 'Fourth edition'] as $index => $label) {
        expect($section)->toContain($label);
        if ($index > 0) {
            expect(strpos($section, $label))->toBeGreaterThan((int) strpos($section, ['First edition', 'Second edition', 'Third edition'][$index - 1]));
        }
    }
    expect(substr_count($section, 'Winners and photographs coming soon.'))->toBe(4);
    expect(substr_count($section, 'Year to be added'))->toBe(4);
    expect($section)->not->toContain('<img');
    expect(preg_match('/\b(19|20)\d{2}\b/', strip_tags($section)))->toBe(0);
});

it('speaks Yoruba on the Yoruba page', function () {
    get('/yo/archive')->assertSee('Ẹ̀dà kẹfà')->assertSee('Ẹ̀dà àkọ́kọ́')->assertSee('A ó fi ọdún kún un')->assertSee('Àwọn olùborí àti àwọn fọ́tò ń bọ̀ láìpẹ́.');
});

it('takes an edition out of the placeholders once it is in the archive', function () {
    config(['site.archive_pending' => [1, 2, 3, 4, 5]]);

    $html = (string) get('/en/archive')->getContent();
    $section = explode('</section>', explode('aria-labelledby="earlier-title"', $html)[1])[0];

    expect($section)->not->toContain('Fifth edition');
    expect(substr_count($section, 'Year to be added'))->toBe(4);
});

it('names a winner only when her consent is on record', function () {
    config(['site.archive.0.winner' => ['name' => 'Ada Example', 'consent' => false]]);
    expect((string) get('/en/archive')->getContent())->not->toContain('Ada Example');

    config(['site.archive.0.winner' => ['name' => 'Ada Example', 'consent' => 'yes']]);
    expect((string) get('/en/archive')->getContent())->not->toContain('Ada Example');

    config(['site.archive.0.winner' => ['name' => 'Ada Example', 'consent' => true]]);
    $html = (string) get('/en/archive')->getContent();

    expect($html)->toContain('Ada Example');
    expect(substr_count($html, 'The winner’s name will be added with her consent.'))->toBe(1);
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
