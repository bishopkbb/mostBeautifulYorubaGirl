<?php

use function Pest\Laravel\get;

function withHeroFile(string $name, callable $test): void
{
    $path = public_path("media/$name");
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, 'not a real video');
    config(['site.hero.video' => "media/$name"]);

    try {
        $test();
    } finally {
        unlink($path);
    }
}

it('names the pageant in a heading that only assistive tools and search engines see', function (string $path, string $name) {
    $html = (string) get($path)->assertOk()->getContent();

    preg_match('/<h1 class="sr-only">(.*?)<\/h1>/s', $html, $heading);

    expect(trim((string) preg_replace('/\s+/', ' ', $heading[1] ?? '')))->toBe($name);
})->with([
    'English' => ['/en', 'The Most Beautiful Yoruba Girl'],
    'Yoruba' => ['/yo', 'Ọmọbìnrin Yorùbá Tó Lẹ́wà Jùlọ'],
]);

it('puts nothing over the video but the buttons and a light fade at the top', function () {
    $html = (string) get('/en')->getContent();

    foreach (['data-overlay="base"', 'data-overlay="halo"', 'A celebration of our culture'] as $absent) {
        expect($html)->not->toContain($absent);
    }
    expect(substr_count($html, 'bg-linear-to-b from-scrim/60 to-transparent'))->toBe(1);
});

it('offers to register and to meet the contestants, in the language of the page', function () {
    get('/en')->assertSee('href="'.url('/account/register').'"', false)->assertSee('href="'.url('/en/contestants').'"', false)->assertSee('Meet the contestants');
    get('/yo')->assertSee('href="'.url('/yo/contestants').'"', false)->assertSee('Pàdé àwọn olùdíje');
});

it('loads the video only when its file exists, and always shows the poster', function () {
    config(['site.hero.video' => 'media/not-there.mp4']);
    get('/en')->assertDontSee('data-src=', false)->assertSee('images/hero-poster.webp');

    withHeroFile('hero-test.mp4', function () {
        get('/en')->assertSee('data-src="'.asset('media/hero-test.mp4').'"', false)->assertSee('images/hero-poster.webp');
    });
});

it('keeps the video decorative: silent, looping, not loaded until the script decides, and out of the way of assistive tools', function () {
    $html = (string) get('/en')->getContent();

    preg_match('/<video[^>]*>/s', $html, $video);

    foreach (['muted', 'loop', 'playsinline', 'preload="none"', 'aria-hidden="true"', 'tabindex="-1"'] as $attribute) {
        expect($video[0] ?? '')->toContain($attribute);
    }
    expect($video[0] ?? '')->not->toContain('autoplay');
    expect($video[0] ?? '')->not->toContain(' src=');
});

it('labels the sound control in both languages', function () {
    get('/en')->assertSee('data-sound-on="Turn the video sound on"', false)->assertSee('data-sound-off="Turn the video sound off"', false);
    get('/yo')->assertSee('data-sound-on="Tan ohùn fídíò"', false);
});

it('labels the pause control in both languages', function () {
    get('/en')->assertSee('data-pause="Pause the background video"', false)->assertSee('data-play="Play the background video"', false);
    get('/yo')->assertSee('data-pause="Dá fídíò ẹ̀yìn dúró"', false);
});
