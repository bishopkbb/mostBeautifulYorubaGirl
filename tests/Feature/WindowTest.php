<?php

use App\Models\Edition;
use App\Models\Event;
use App\Models\Stage;
use App\Models\Window;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeStageWithEvents(string $slug = 'edition-one'): Stage
{
    $edition = Edition::create(['slug' => $slug, 'name' => ['en' => 'Edition'], 'year' => 2027]);

    return Stage::create(['edition_id' => $edition->id, 'kind' => 'finale', 'name' => ['en' => 'Finale'], 'position' => 1]);
}

function makeEventOf(Stage $stage): Event
{
    return Event::create(['stage_id' => $stage->id, 'name' => ['en' => 'Night'], 'venue' => 'Hall', 'starts_at' => '2027-12-18 17:00:00+00', 'ends_at' => '2027-12-18 21:00:00+00']);
}

/** @param array<string, mixed> $overrides */
function makeWindow(Stage $stage, array $overrides = []): Window
{
    return Window::create([...['stage_id' => $stage->id, 'kind' => 'voting', 'opens_at' => '2027-12-01 08:00:00+00', 'closes_at' => '2027-12-10 18:00:00+00'], ...$overrides]);
}

it('keeps a window with a five minute grace and no manual change', function () {
    $window = Window::findOrFail(makeWindow(makeStageWithEvents())->id);

    expect($window->grace_seconds)->toBe(300)
        ->and($window->manual_status)->toBe('none')
        ->and($window->manual_at)->toBeNull()
        ->and($window->opens_at->utc()->format('Y-m-d H:i'))->toBe('2027-12-01 08:00');
});

it('refuses a window of the same kind that overlaps in time', function (string $opens, string $closes) {
    $stage = makeStageWithEvents();
    makeWindow($stage);

    makeWindow($stage, ['opens_at' => $opens, 'closes_at' => $closes]);
})->with([
    'inside it' => ['2027-12-03 08:00:00+00', '2027-12-04 08:00:00+00'],
    'across the start' => ['2027-11-28 08:00:00+00', '2027-12-02 08:00:00+00'],
    'across the end' => ['2027-12-09 08:00:00+00', '2027-12-12 08:00:00+00'],
    'around it' => ['2027-11-01 08:00:00+00', '2027-12-30 08:00:00+00'],
    'one second before it closes' => ['2027-12-10 17:59:59+00', '2027-12-12 08:00:00+00'],
])->throws(QueryException::class, 'windows_no_overlap');

it('lets windows of the same kind follow each other, even back to back', function () {
    $stage = makeStageWithEvents();
    makeWindow($stage);
    makeWindow($stage, ['opens_at' => '2027-12-10 18:00:00+00', 'closes_at' => '2027-12-12 18:00:00+00']);
    makeWindow($stage, ['opens_at' => '2027-11-01 08:00:00+00', 'closes_at' => '2027-12-01 08:00:00+00']);

    expect(Window::count())->toBe(3);
});

it('lets windows of different kinds overlap', function () {
    $stage = makeStageWithEvents();
    makeWindow($stage);
    makeWindow($stage, ['kind' => 'registration']);
    makeWindow($stage, ['kind' => 'ticket_sales']);

    expect(Window::count())->toBe(3);
});

it('lets windows of different stages overlap', function () {
    makeWindow(makeStageWithEvents('one'));
    makeWindow(makeStageWithEvents('two'));

    expect(Window::count())->toBe(2);
});

it('keeps ticket sales of different events apart and from the stage wide sales', function () {
    $stage = makeStageWithEvents();
    $first = makeEventOf($stage);
    $second = makeEventOf($stage);

    makeWindow($stage, ['kind' => 'ticket_sales']);
    makeWindow($stage, ['kind' => 'ticket_sales', 'event_id' => $first->id]);
    makeWindow($stage, ['kind' => 'ticket_sales', 'event_id' => $second->id]);

    expect(Window::count())->toBe(3);

    makeWindow($stage, ['kind' => 'ticket_sales', 'event_id' => $first->id, 'opens_at' => '2027-12-02 08:00:00+00']);
})->throws(QueryException::class, 'windows_no_overlap');

it('refuses a window the database should not hold', function (string $column, mixed $value) {
    makeWindow(makeStageWithEvents(), [$column => $value]);
})->with([
    'unknown kind' => ['kind', 'streaming'],
    'closing before opening' => ['closes_at', '2027-11-30 08:00:00+00'],
    'closing when opening' => ['closes_at', '2027-12-01 08:00:00+00'],
    'negative grace' => ['grace_seconds', -1],
    'unknown manual status' => ['manual_status', 'paused'],
    'a manual status without a time' => ['manual_status', 'closed_early'],
    'a manual time without a status' => ['manual_at', '2027-12-02 08:00:00+00'],
])->throws(QueryException::class);

it('accepts a manual change with its time', function () {
    $window = makeWindow(makeStageWithEvents(), ['manual_status' => 'closed_early', 'manual_at' => '2027-12-05 12:00:00+00']);

    expect(Window::findOrFail($window->id)->manual_status)->toBe('closed_early');
});

it('refuses an event window for registration or voting', function (string $kind) {
    $stage = makeStageWithEvents();

    makeWindow($stage, ['kind' => $kind, 'event_id' => makeEventOf($stage)->id]);
})->with(['registration', 'voting'])->throws(QueryException::class, 'windows_event_only_for_tickets');

it('refuses an event that belongs to another stage', function () {
    $other = makeStageWithEvents('other');

    makeWindow(makeStageWithEvents('this'), ['kind' => 'ticket_sales', 'event_id' => makeEventOf($other)->id]);
})->throws(QueryException::class, 'windows_event_id_stage_id_foreign');

it('does not let a stage or an event be deleted while a window uses it', function () {
    $stage = makeStageWithEvents();
    $event = makeEventOf($stage);
    makeWindow($stage, ['kind' => 'ticket_sales', 'event_id' => $event->id]);

    expect(fn () => $event->delete())->toThrow(QueryException::class)
        ->and(fn () => $stage->delete())->toThrow(QueryException::class);
});
