<?php

use App\Database\Constraints;
use App\Translation\Translation;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Support\ProbeModel;

uses(RefreshDatabase::class);

beforeEach(function () {
    Schema::create('translation_probe', function (Blueprint $table) {
        $table->id();
        $table->jsonb('name');
    });
    Constraints::requireEnglish('translation_probe', 'name');
});

it('shows the text of the current language', function () {
    $name = Translation::of('Voting', 'Ìdìbò');

    app()->setLocale('yo');
    expect($name->text())->toBe('Ìdìbò')->and((string) $name)->toBe('Ìdìbò');

    app()->setLocale('en');
    expect($name->text())->toBe('Voting')->and((string) $name)->toBe('Voting');
});

it('falls back to English when Yoruba is missing, blank or the language is unknown', function (?string $yoruba) {
    $name = Translation::of('Voting', $yoruba);

    expect($name->text('yo'))->toBe('Voting')
        ->and($name->text('fr'))->toBe('Voting')
        ->and($name->hasYoruba())->toBeFalse();
})->with([null, '', '   ']);

it('stores one normalised form of the same Yoruba word', function () {
    $precomposed = "\u{1ECD}\u{0301}"; // ọ as one letter, then the acute mark
    $decomposed = "o\u{0323}\u{0301}"; // o, then the dot below, then the acute mark

    expect($decomposed)->not->toBe($precomposed)
        ->and(Translation::of('x', $decomposed)->text('yo'))->toBe(Translation::of('x', $precomposed)->text('yo'));
});

it('trims the text', function () {
    expect(Translation::of('  Voting ', ' Ìdìbò ')->toArray())->toBe(['en' => 'Voting', 'yo' => 'Ìdìbò']);
});

it('leaves a missing Yoruba text out of its array', function () {
    expect(Translation::of('Voting')->toArray())->toBe(['en' => 'Voting']);
});

it('refuses an empty English text', function (string $english) {
    Translation::of($english);
})->with(['', '   '])->throws(InvalidArgumentException::class);

it('reads and writes through the model cast', function () {
    $saved = ProbeModel::create(['name' => Translation::of('Voting', 'Ìdìbò')]);

    $found = ProbeModel::findOrFail($saved->id);
    app()->setLocale('yo');

    expect($found->name->text('en'))->toBe('Voting')
        ->and((string) $found->name)->toBe('Ìdìbò');
});

it('accepts the two languages as an array', function () {
    $saved = ProbeModel::create(['name' => ['en' => 'Tickets', 'yo' => 'Tíkẹ́ẹ̀tì']]);

    expect(ProbeModel::findOrFail($saved->id)->name->text('yo'))->toBe('Tíkẹ́ẹ̀tì');
});

it('shows English when the stored Yoruba is missing', function () {
    $saved = ProbeModel::create(['name' => ['en' => 'Tickets']]);
    app()->setLocale('yo');

    expect((string) ProbeModel::findOrFail($saved->id)->name)->toBe('Tickets');
});

it('lets the database refuse a text without English', function (string $json) {
    DB::table('translation_probe')->insert(['name' => $json]);
})->with([
    'no English' => '{"yo":"Ìdìbò"}',
    'blank English' => '{"en":"  ","yo":"Ìdìbò"}',
    'English not text' => '{"en":5}',
    'Yoruba not text' => '{"en":"Voting","yo":5}',
    'not an object' => '"Voting"',
])->throws(QueryException::class, 'translation_probe_name_en_required');

it('lets the database accept English alone', function () {
    DB::table('translation_probe')->insert(['name' => '{"en":"Voting"}']);

    expect(DB::table('translation_probe')->count())->toBe(1);
});
