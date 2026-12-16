<?php

use App\Models\Edition;
use App\Models\Event;
use App\Models\Stage;
use App\Models\StateCode;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/** @param array<string, mixed> $overrides */
function makeEdition(array $overrides = []): Edition
{
    return Edition::create([...['slug' => 'seventh-edition', 'name' => ['en' => 'Seventh Edition', 'yo' => 'Ẹ̀dà Keje'], 'year' => 2027], ...$overrides]);
}

/** @param array<string, mixed> $overrides */
function makeStage(Edition $edition, array $overrides = []): Stage
{
    return Stage::create([...['edition_id' => $edition->id, 'kind' => 'finale', 'name' => ['en' => 'Grand Finale'], 'position' => 1], ...$overrides]);
}

/** @param array<string, mixed> $overrides */
function makeEvent(Stage $stage, array $overrides = []): Event
{
    return Event::create([...['stage_id' => $stage->id, 'name' => ['en' => 'Finale Night'], 'venue' => 'Eko Convention Centre, Lagos', 'starts_at' => '2027-12-18 17:00:00+00', 'ends_at' => '2027-12-18 21:00:00+00'], ...$overrides]);
}

it('keeps an edition with its translated name and a draft status', function () {
    $edition = makeEdition();

    $saved = Edition::findOrFail($edition->id);

    expect($saved->status)->toBe('draft')
        ->and($saved->name->text('yo'))->toBe('Ẹ̀dà Keje');
});

it('refuses an edition column the database should not hold', function (string $column, mixed $value) {
    makeEdition([$column => $value]);
})->with([
    'a slug with a space' => ['slug', 'Not Allowed'],
    'a slug with capitals' => ['slug', 'Seventh-Edition'],
    'a slug with a trailing hyphen' => ['slug', 'seventh-'],
    'an unknown status' => ['status', 'finished'],
])->throws(QueryException::class);

it('refuses an edition that ends before it starts', function () {
    makeEdition(['starts_on' => '2027-12-20', 'ends_on' => '2027-12-01']);
})->throws(QueryException::class, 'editions_dates_in_order');

it('keeps a slug unique', function () {
    makeEdition();
    makeEdition();
})->throws(QueryException::class, 'editions_slug_unique');

it('orders the stages of an edition and keeps positions unique', function () {
    $edition = makeEdition();
    makeStage($edition, ['position' => 2, 'kind' => 'finale']);
    makeStage($edition, ['position' => 1, 'kind' => 'auditions', 'name' => ['en' => 'Auditions']]);

    expect($edition->stages->pluck('position')->all())->toBe([1, 2]);

    expect(fn () => makeStage($edition, ['position' => 2]))->toThrow(QueryException::class, 'stages_edition_id_position_unique');
});

it('refuses a stage with an unknown kind or a position below one', function (string $column, mixed $value) {
    makeStage(makeEdition(), [$column => $value]);
})->with([
    'unknown kind' => ['kind', 'party'],
    'position zero' => ['position', 0],
])->throws(QueryException::class);

it('gives every event a random public identifier and orders events by start', function () {
    $stage = makeStage(makeEdition());
    $late = makeEvent($stage, ['starts_at' => '2027-12-19 17:00:00+00', 'ends_at' => '2027-12-19 21:00:00+00']);
    $early = makeEvent($stage);

    expect($stage->events->pluck('id')->all())->toBe([$early->id, $late->id])
        ->and(DB::table('events')->pluck('public_id')->unique())->toHaveCount(2)
        ->and(DB::table('events')->value('public_id'))->toMatch('/^[0-9a-f-]{36}$/');
});

it('refuses an event that ends before it starts', function () {
    makeEvent(makeStage(makeEdition()), ['ends_at' => '2027-12-18 16:00:00+00']);
})->throws(QueryException::class, 'events_ends_after_start');

it('keeps the instant whatever offset it is written with', function (string $zone) {
    DB::statement("SET TIME ZONE '$zone'");

    $event = makeEvent(makeStage(makeEdition()), ['starts_at' => '2027-12-18 18:00:00+01', 'ends_at' => '2027-12-18 22:00:00+01']);

    expect(Event::findOrFail($event->id)->starts_at->utc()->format('H:i'))->toBe('17:00')
        ->and(DB::table('events')->whereRaw("starts_at = '2027-12-18 17:00:00+00'")->count())->toBe(1);
})->with(['UTC', 'Africa/Lagos', 'Asia/Tokyo', 'America/Los_Angeles']);

it('opens every connection in UTC', function () {
    expect(DB::scalar('SHOW TIME ZONE'))->toBe('UTC');
});

it('does not let a structure be deleted while something is built on it', function () {
    $edition = makeEdition();
    $stage = makeStage($edition);
    makeEvent($stage);

    expect(fn () => $stage->delete())->toThrow(QueryException::class)
        ->and(fn () => $edition->delete())->toThrow(QueryException::class);
});

it('lists the 36 states and the capital territory with one code each', function () {
    expect(StateCode::count())->toBe(37)
        ->and(DB::table('state_codes')->whereRaw("code !~ '^[A-Z]{3}$'")->count())->toBe(0)
        ->and(StateCode::find('FCT')?->name->text('en'))->toBe('Federal Capital Territory');
});

it('names Lagos in both languages and falls back to English where Yoruba is not agreed', function () {
    app()->setLocale('yo');

    expect((string) StateCode::findOrFail('LAG')->name)->toBe('Èkó')
        ->and((string) StateCode::findOrFail('KAN')->name)->toBe('Kano');
});

it('refuses a state code that is not three capital letters', function (string $code) {
    DB::table('state_codes')->insert(['code' => $code, 'name' => '{"en":"Somewhere"}']);
})->with(['lag', 'LA', 'LAGO', 'L4G'])->throws(QueryException::class);

it('requires English text in every translated column of the structure', function (string $table) {
    $constraint = "{$table}_name_en_required";

    expect(DB::table('pg_constraint')->where('conname', $constraint)->count())->toBe(1);
})->with(['editions', 'stages', 'events', 'state_codes']);
