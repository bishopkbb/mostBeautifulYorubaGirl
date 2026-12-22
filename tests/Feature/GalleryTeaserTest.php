<?php

use function Pest\Laravel\get;

it('shows the photographs with their year and a way into the whole gallery, in the language of the page', function () {
    get('/en')->assertSee('Moments from our grand finales.')->assertSee('Grand Finale 2026')->assertSee('Grand Finale 2025')
        ->assertSee('View the full gallery')->assertSee('href="'.url('/en/gallery').'"', false);
    get('/yo')->assertSee('Àwọn Àwòrán')->assertSee('Ayẹyẹ Ìkẹyìn Ńlá 2026')->assertSee('href="'.url('/yo/gallery').'"', false);
});

it('describes every photograph in both languages and has both sizes of each on disk', function () {
    $english = (string) get('/en')->getContent();
    $yoruba = (string) get('/yo')->getContent();

    foreach (config()->array('site.gallery') as $entry) {
        assert(is_array($entry) && is_string($entry['file']) && is_array($entry['alt']) && is_string($entry['alt']['en']) && is_string($entry['alt']['yo']));
        $file = $entry['file'];

        expect(file_exists(public_path("images/gallery/$file.webp")))->toBeTrue();
        expect(file_exists(public_path("images/gallery/$file-sm.webp")))->toBeTrue();
        expect($english)->toContain('alt="'.e($entry['alt']['en']).'"');
        expect($yoruba)->toContain('alt="'.e($entry['alt']['yo']).'"');
    }
});

it('opens the video in a new tab on its own address and leads the photographs to the gallery page', function () {
    $html = (string) get('/en')->getContent();
    expect($html)->toContain('href="https://www.facebook.com/watch/?v=1147864077727230"')->toContain('Watch the results')->toContain('Opens in a new tab on Facebook');
    expect(substr_count($html, 'target="_blank" rel="noopener"'))->toBe(2);
    expect($html)->toContain('href="https://www.instagram.com/reel/Dg-xBTlCjwe/"')
        ->and($html)->toContain('target="_blank" rel="noopener"')
        ->and(substr_count($html, 'href="'.url('/en/gallery').'"'))->toBeGreaterThanOrEqual(7);
});

it('ignores a video address that is not secure', function () {
    config(['site.gallery' => [['file' => 'video', 'url' => 'http://insecure.example', 'alt' => ['en' => 'Clip']]]]);

    $html = (string) get('/en')->getContent();

    expect($html)->not->toContain('insecure.example')->and($html)->toContain('alt="Clip"');
});

it('leaves the section out when there is nothing to show', function () {
    config(['site.gallery' => []]);

    get('/en')->assertOk()->assertDontSee('id="gallery-title"', false);
});
