<?php

use function Pest\Laravel\get;

it('lists the photographs of every finale, newest finale first, each with a description and both sizes on disk', function () {
    $html = (string) get('/en/gallery')->assertOk()->getContent();

    expect(substr_count($html, 'data-photo '))->toBe(count(config()->array('gallery.photos')));
    expect(count(config()->array('gallery.photos')))->toBe(100);
    expect(strpos($html, 'data-edition="2026"'))->toBeLessThan((int) strpos($html, 'data-edition="2025"'));
    expect($html)->toContain('alt="Photograph 1 of 50 from the Grand Finale 2026"');

    foreach (config()->array('gallery.photos') as $photo) {
        assert(is_array($photo) && is_string($photo['name']));
        expect(file_exists(public_path("images/gallery/photos/{$photo['name']}-sm.webp")))->toBeTrue();
        expect(file_exists(public_path("images/gallery/photos/{$photo['name']}-lg.webp")))->toBeTrue();
    }
});

it('links every photograph to its large picture, so it opens without scripts, and gives the filters only to scripts', function () {
    $html = (string) get('/en/gallery')->getContent();

    expect($html)->toContain('href="'.asset('images/gallery/photos/2026-01-lg.webp').'"');
    expect($html)->toMatch('/<div hidden x-bind:hidden="waiting"/');
    expect(substr_count($html, 'data-edition-button'))->toBe(3);
});

it('uses a description of its own for a photograph, in the language of the page', function () {
    config(['gallery.photos' => [['edition' => 2026, 'name' => '2026-01', 'sm' => [420, 287], 'lg' => [1200, 819], 'alt' => ['en' => 'The queen waves', 'yo' => 'Ayaba n juwọ']]]]);

    expect((string) get('/en/gallery')->getContent())->toContain('alt="The queen waves"');
    expect((string) get('/yo/gallery')->getContent())->toContain('alt="Ayaba n juwọ"');
});

it('shows the two videos as links in a new tab, secure addresses only', function () {
    $html = (string) get('/en/gallery')->getContent();

    expect($html)->toContain('href="https://www.facebook.com/watch/?v=1147864077727230"')->toContain('Watch the results');
    expect($html)->toContain('href="https://www.instagram.com/reel/Dg-xBTlCjwe/"');
    expect(substr_count($html, 'target="_blank" rel="noopener"'))->toBe(2);

    config(['site.gallery.0.url' => 'http://insecure.example']);
    expect((string) get('/en/gallery')->getContent())->not->toContain('insecure.example');
});

it('skips an entry that is incomplete, and says nothing of a section that has nothing', function () {
    config(['gallery.photos' => [['edition' => 2026], ['name' => 'x']], 'site.gallery' => []]);

    $html = (string) get('/en/gallery')->assertOk()->getContent();

    expect($html)->not->toContain('data-photo ');
    expect($html)->not->toContain('id="photos-title"');
    expect($html)->not->toContain('id="videos-title"');
});

it('speaks Yoruba on the Yoruba page', function () {
    $html = (string) get('/yo/gallery')->getContent();

    expect($html)->toContain('Àwọn fọ́tò')->toContain('Fọ́tò 1 nínú 50 láti Ayẹyẹ Ìkẹyìn Ńlá 2026')->toContain('Fọ́tò tó kàn');
});
