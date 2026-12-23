<?php

use App\Http\ErrorResponse;
use Illuminate\Support\Arr;
use Symfony\Component\Finder\Finder;

/** @return array<string, string> Every string of a language, keyed as `file.key` */
function stringsOf(string $locale): array
{
    $strings = [];

    foreach ((new Finder)->files()->in(lang_path($locale))->name('*.php') as $file) {
        $name = $file->getBasename('.php');

        // Read the project's own file: the translator also merges the framework's bundled English messages.
        foreach (Arr::dot(Arr::wrap(require $file->getPathname())) as $key => $text) {
            $strings["$name.$key"] = is_string($text) ? $text : '';
        }
    }

    return $strings;
}

/** @return list<string> The first argument of every translation call in the code, as written */
function keysUsedInCode(): array
{
    $finder = (new Finder)->files()->in([app_path(), resource_path('views'), base_path('routes')])->name(['*.php']);
    $used = [];

    foreach ($finder as $file) {
        preg_match_all('/(?:__|trans|trans_choice|@lang|Lang::get)\(\s*[\'"]([^\'"]+)[\'"]/', $file->getContents(), $matches);
        array_push($used, ...$matches[1]);
    }

    // The error page builds its keys from the error code. The last test below checks every code it can build.
    return array_values(array_diff($used, ['errors.$code', 'errors.title_$code']));
}

/** @return list<string> */
function placeholdersOf(string $text): array
{
    preg_match_all('/:[a-z_]+/i', $text, $matches);

    return array_values(array_unique($matches[0]));
}

it('has the same keys in English and Yoruba', function () {
    $english = array_keys(stringsOf('en'));
    $yoruba = array_keys(stringsOf('yo'));

    expect(array_values(array_diff($english, $yoruba)))->toBe([], 'missing in Yoruba')
        ->and(array_values(array_diff($yoruba, $english)))->toBe([], 'missing in English');
});

it('has no empty string', function (string $locale) {
    expect(array_keys(array_filter(stringsOf($locale), fn (string $text) => trim($text) === '')))->toBe([]);
})->with(['en', 'yo']);

it('uses the same placeholders in both languages', function () {
    $yoruba = stringsOf('yo');

    foreach (stringsOf('en') as $key => $text) {
        expect(placeholdersOf($yoruba[$key] ?? ''))->toEqualCanonicalizing(placeholdersOf($text), $key);
    }
});

it('keeps Yoruba text in one normalised form', function () {
    foreach (stringsOf('yo') as $key => $text) {
        expect(Normalizer::isNormalized($text, Normalizer::FORM_C))->toBeTrue($key);
    }
});

it('passes only keys to the translation functions', function () {
    $notKeys = array_values(array_filter(keysUsedInCode(), fn (string $key) => preg_match('/^[a-z0-9_]+(\.[a-z0-9_]+)+$/', $key) !== 1));

    expect($notKeys)->toBe([]);
});

it('defines every key that the code and the views use', function () {
    $defined = array_keys(stringsOf('en'));

    expect(array_values(array_diff(array_unique(keysUsedInCode()), $defined)))->toBe([]);
});

it('defines the message of every error code the error page can build', function () {
    $defined = array_keys(stringsOf('en'));

    foreach (array_unique([...ErrorResponse::CODES, 'server_error', 'bad_request']) as $code) {
        expect($defined)->toContain("errors.$code");
        expect($defined)->toContain("errors.title_$code");
    }
});
