<?php

use Symfony\Component\Finder\Finder;

const TOKEN_FILE = 'resources/css/tokens.css';

/** @return array<string, array{light: string, dark: string}> */
function tokens(): array
{
    $css = (string) file_get_contents(base_path(TOKEN_FILE));
    preg_match_all('/--color-([a-z-]+):([^;]+);/', $css, $declarations, PREG_SET_ORDER);

    $tokens = [];
    foreach ($declarations as $declaration) {
        preg_match_all('/#[0-9a-f]{6}/', $declaration[2], $colours);
        $light = $colours[0][0] ?? '';

        $tokens[$declaration[1]] = ['light' => $light, 'dark' => $colours[0][1] ?? $light];
    }

    return $tokens;
}

function luminance(string $hex): float
{
    $channels = array_map(function (string $part) {
        $value = hexdec($part) / 255;

        return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
    }, str_split(ltrim($hex, '#'), 2));

    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

function contrast(string $first, string $second): float
{
    [$lighter, $darker] = [max(luminance($first), luminance($second)), min(luminance($first), luminance($second))];

    return ($lighter + 0.05) / ($darker + 0.05);
}

it('defines every token for both themes', function () {
    expect(tokens())->not->toBeEmpty();

    foreach (tokens() as $name => $values) {
        expect($values['light'])->toMatch('/^#[0-9a-f]{6}$/', $name)
            ->and($values['dark'])->toMatch('/^#[0-9a-f]{6}$/', $name);
    }
});

it('keeps text readable in both themes (4.5 to 1)', function (string $text, string $background) {
    foreach (['light', 'dark'] as $theme) {
        expect(contrast(tokens()[$text][$theme], tokens()[$background][$theme]))
            ->toBeGreaterThanOrEqual(4.5, "$text on $background, $theme theme");
    }
})->with([
    ['ink', 'page'], ['ink', 'surface'], ['ink', 'panel'], ['ink-muted', 'panel'], ['heading', 'panel'], ['accent', 'panel'], ['on-media', 'header'], ['gold', 'header'],
    ['ink-muted', 'page'], ['ink-muted', 'surface'],
    ['heading', 'page'], ['heading', 'surface'],
    ['accent', 'page'], ['accent', 'surface'],
    ['badge-ink', 'badge'],
    ['on-gold', 'gold'], ['on-gold', 'gold-deep'],
    ['on-media', 'scrim'], ['gold', 'scrim'], ['gold-bright', 'scrim'],
    ['danger', 'page'], ['danger', 'surface'],
    ['success', 'page'], ['success', 'surface'],
]);

it('keeps outlines and focus rings visible in both themes (3 to 1)', function (string $line, string $background) {
    foreach (['light', 'dark'] as $theme) {
        expect(contrast(tokens()[$line][$theme], tokens()[$background][$theme]))
            ->toBeGreaterThanOrEqual(3.0, "$line on $background, $theme theme");
    }
})->with([['outline', 'page'], ['focus', 'page'], ['focus', 'surface'], ['media-focus', 'scrim'], ['media-focus', 'header']]);

it('has colour values in the token file and nowhere else', function () {
    $finder = (new Finder)->files()->in([resource_path('css'), resource_path('views'), resource_path('js')])->notName('tokens.css');
    $found = [];

    foreach ($finder as $file) {
        $isStyle = $file->getExtension() === 'css';
        $pattern = $isStyle
            ? '/(?<![&\w\/])#(?:[0-9a-fA-F]{8}|[0-9a-fA-F]{6}|[0-9a-fA-F]{4}|[0-9a-fA-F]{3})\b|\b(?:rgba?|hsla?|oklch|oklab|lab|lch)\(/'
            : '/(?<![&\w\/])#(?:[0-9a-fA-F]{8}|[0-9a-fA-F]{6})\b|\b(?:rgba?|hsla?|oklch|oklab)\(/';

        if (preg_match($pattern, $file->getContents()) === 1) {
            $found[] = $file->getRelativePathname();
        }
    }

    expect($found)->toBe([]);
});

it('has no colour literal in Tailwind classes of the views', function () {
    $finder = (new Finder)->files()->in(resource_path('views'))->name('*.blade.php');
    $found = [];

    foreach ($finder as $file) {
        if (preg_match('/\b(?:bg|text|border|ring|fill|stroke|from|to|via)-(?:\[(?:#|rgb|hsl|oklch|oklab|color)|(?:red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose|slate|gray|zinc|neutral|stone|black|white)\b)/', $file->getContents()) === 1) {
            $found[] = $file->getRelativePathname();
        }
    }

    expect($found)->toBe([]);
});

it('keeps the hero buttons readable over the brightest frame of any video', function () {
    $hero = (string) file_get_contents(resource_path('views/components/hero.blade.php'));
    preg_match("/button = '[^']*?bg-scrim\/(\d+)/", $hero, $backing);
    $strength = ((int) ($backing[1] ?? 0)) / 100;
    $scrim = tokens()['scrim']['dark'];

    // The brightest possible frame, white, under the dark backing of the button.
    $behind = '#'.implode('', array_map(
        fn (int $channel) => str_pad(dechex((int) round(255 * (1 - $strength) + hexdec(substr($scrim, 1 + $channel * 2, 2)) * $strength)), 2, '0', STR_PAD_LEFT),
        [0, 1, 2],
    ));

    expect($strength)->toBeGreaterThan(0)
        ->and(contrast(tokens()['on-media']['dark'], $behind))->toBeGreaterThanOrEqual(4.5);
});

it('keeps the words on the frosted card readable over the brightest part of the real photograph', function () {
    $card = (string) file_get_contents(resource_path('views/components/why.blade.php'));
    preg_match('/bg-scrim\/(\d+)/', $card, $backing);
    $strength = ((int) ($backing[1] ?? 0)) / 100;
    $scrim = tokens()['scrim']['dark'];

    // What a blurred backdrop shows: the middle of the photograph, averaged into blocks about the size of the blur.
    $photo = imagecreatefromwebp(public_path('images/why-sm.webp'));
    expect($photo)->not->toBeFalse();
    assert($photo !== false);
    [$width, $height] = [imagesx($photo), imagesy($photo)];
    $blocks = imagecreatetruecolor(26, 30);
    imagecopyresampled($blocks, $photo, 0, 0, (int) ($width * 0.28), (int) ($height * 0.05), 26, 30, (int) ($width * 0.44), (int) ($height * 0.9));

    $brightest = [0, 0, 0];
    for ($x = 0; $x < 26; $x++) {
        for ($y = 0; $y < 30; $y++) {
            $at = imagecolorat($blocks, $x, $y);
            $pixel = [($at >> 16) & 255, ($at >> 8) & 255, $at & 255];
            $brightest = luminance(sprintf('#%02x%02x%02x', ...$pixel)) > luminance(sprintf('#%02x%02x%02x', ...$brightest)) ? $pixel : $brightest;
        }
    }

    $behind = '#'.implode('', array_map(
        fn (int $channel) => str_pad(dechex((int) round($brightest[$channel] * (1 - $strength) + hexdec(substr($scrim, 1 + $channel * 2, 2)) * $strength)), 2, '0', STR_PAD_LEFT),
        [0, 1, 2],
    ));

    expect($strength)->toBeGreaterThan(0)
        ->and(contrast(tokens()['on-media']['dark'], $behind))->toBeGreaterThanOrEqual(4.5)
        ->and(contrast(tokens()['gold-bright']['dark'], $behind))->toBeGreaterThanOrEqual(3.0);
});

it('keeps the caption on each contestant card readable over a white photograph', function () {
    $cards = (string) file_get_contents(resource_path('views/components/contestants.blade.php'));
    preg_match('/via-scrim\/(\d+)/', $cards, $backing);
    $strength = ((int) ($backing[1] ?? 0)) / 100;
    $scrim = tokens()['scrim']['dark'];

    // The weakest part of the gradient that still has words on it, over the brightest possible picture.
    $behind = '#'.implode('', array_map(
        fn (int $channel) => str_pad(dechex((int) round(255 * (1 - $strength) + hexdec(substr($scrim, 1 + $channel * 2, 2)) * $strength)), 2, '0', STR_PAD_LEFT),
        [0, 1, 2],
    ));

    expect($strength)->toBeGreaterThan(0)
        ->and(contrast(tokens()['on-media']['dark'], $behind))->toBeGreaterThanOrEqual(4.5)
        ->and(contrast(tokens()['gold-bright']['dark'], $behind))->toBeGreaterThanOrEqual(4.5);
});

it('keeps the words on the picture of an inner page header readable over the brightest possible photograph', function () {
    $header = (string) file_get_contents(resource_path('views/components/page-hero.blade.php'));
    preg_match('/via-scrim\/(\d+)/', $header, $backing);
    $strength = ((int) ($backing[1] ?? 0)) / 100;
    $scrim = tokens()['scrim']['dark'];

    // The words sit in the lower half, where the gradient is at least as strong as this middle value.
    $behind = '#'.implode('', array_map(
        fn (int $channel) => str_pad(dechex((int) round(255 * (1 - $strength) + hexdec(substr($scrim, 1 + $channel * 2, 2)) * $strength)), 2, '0', STR_PAD_LEFT),
        [0, 1, 2],
    ));

    expect($strength)->toBeGreaterThan(0);
    expect(contrast(tokens()['on-media']['dark'], $behind))->toBeGreaterThanOrEqual(4.5);
    expect(contrast(tokens()['gold-bright']['dark'], $behind))->toBeGreaterThanOrEqual(3.0);
});
