<?php

use App\Models\Edition;
use App\Models\Stage;
use App\Models\Window;
use App\Models\WindowState;
use App\Models\WindowTransition;
use App\Windows\SyncWindowStates;
use App\Windows\WindowStateChanged;
use Illuminate\Console\Scheduling\Event as ScheduledEvent;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\PendingCommand;
use Tests\Support\FakeClock;

use function Pest\Laravel\artisan;

uses(RefreshDatabase::class);

function syncStage(): Stage
{
    $edition = Edition::create(['slug' => 'sync-edition', 'name' => ['en' => 'Edition'], 'year' => 2027]);

    return Stage::create(['edition_id' => $edition->id, 'kind' => 'finale', 'name' => ['en' => 'Finale'], 'position' => 1]);
}

/**
 * A voting window from 1 December 08:00 to 10 December 18:00 with five minutes of grace, unless told otherwise.
 *
 * @param  array<string, mixed>  $overrides
 */
function syncWindow(array $overrides = []): Window
{
    return Window::create([...['stage_id' => syncStage()->id, 'kind' => 'voting', 'opens_at' => '2027-12-01 08:00:00+00', 'closes_at' => '2027-12-10 18:00:00+00'], ...$overrides]);
}

function syncRun(): int
{
    return app(SyncWindowStates::class)();
}

/** @return array<int, string> The recorded steps as "from>to" */
function steps(Window $window): array
{
    return WindowTransition::where('window_id', $window->id)->orderBy('id')->get()->map(fn (WindowTransition $change) => $change->from_state->value.'>'.$change->to_state->value)->values()->all();
}

it('starts every window as scheduled', function () {
    expect(Window::findOrFail(syncWindow()->id)->state)->toBe(WindowState::Scheduled);
});

it('records nothing while a window is still ahead', function () {
    FakeClock::at('2027-11-30 12:00:00+00');
    $window = syncWindow();

    expect(syncRun())->toBe(0);
    expect(steps($window))->toBe([]);
    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Scheduled);
});

it('opens a window at the very second it opens, and not a second before', function () {
    $clock = FakeClock::at('2027-12-01 07:59:59+00');
    $window = syncWindow();

    expect(syncRun())->toBe(0);

    $clock->to('2027-12-01 08:00:00+00');
    expect(syncRun())->toBe(1);

    $stored = Window::findOrFail($window->id);
    $change = WindowTransition::where('window_id', $window->id)->firstOrFail();

    expect($stored->state)->toBe(WindowState::Open);
    expect($stored->state_changed_at?->utc()->format('Y-m-d H:i:s'))->toBe('2027-12-01 08:00:00');
    expect($change->due_at->utc()->format('Y-m-d H:i:s'))->toBe('2027-12-01 08:00:00');
    expect($change->lateBySeconds())->toBe(0);
});

it('follows a window through open, grace and closed, each step at its own boundary', function () {
    $clock = FakeClock::at('2027-12-01 08:00:00+00');
    $window = syncWindow();

    foreach ([
        ['2027-12-01 08:00:00+00', 1, WindowState::Open],
        ['2027-12-10 17:59:59+00', 0, WindowState::Open],
        ['2027-12-10 18:00:00+00', 1, WindowState::Grace],
        ['2027-12-10 18:04:59+00', 0, WindowState::Grace],
        ['2027-12-10 18:05:00+00', 1, WindowState::Closed],
        ['2027-12-11 08:00:00+00', 0, WindowState::Closed],
    ] as [$at, $changed, $state]) {
        $clock->to($at);

        expect(syncRun())->toBe($changed, $at);
        expect(Window::findOrFail($window->id)->state)->toBe($state, $at);
    }

    expect(steps($window))->toBe(['scheduled>open', 'open>grace', 'grace>closed']);
});

it('does nothing the second time it runs at the same moment', function () {
    FakeClock::at('2027-12-02 12:00:00+00');
    $window = syncWindow();

    expect(syncRun())->toBe(1);
    expect(syncRun())->toBe(0);
    expect(steps($window))->toBe(['scheduled>open']);
});

it('records every state passed when the scheduler was away, each with the time it was due', function () {
    FakeClock::at('2027-12-10 19:00:00+00');
    $window = syncWindow();

    expect(syncRun())->toBe(1);

    $changes = WindowTransition::where('window_id', $window->id)->orderBy('id')->get();

    expect(steps($window))->toBe(['scheduled>open', 'open>grace', 'grace>closed']);
    expect($changes->map(fn (WindowTransition $change) => $change->due_at->utc()->format('Y-m-d H:i:s'))->all())
        ->toBe(['2027-12-01 08:00:00', '2027-12-10 18:00:00', '2027-12-10 18:05:00']);
    expect($changes->map(fn (WindowTransition $change) => $change->lateBySeconds())->all())
        ->toBe([9 * 86400 + 11 * 3600, 3600, 3300]);
});

it('skips the grace step for a window without grace', function () {
    $clock = FakeClock::at('2027-12-05 12:00:00+00');
    $window = syncWindow(['grace_seconds' => 0]);
    syncRun();

    $clock->to('2027-12-10 18:00:00+00');
    syncRun();

    expect(steps($window))->toBe(['scheduled>open', 'open>closed']);
});

it('closes a window that never opened without pretending it opened', function () {
    FakeClock::at('2027-12-03 12:00:00+00');
    $window = syncWindow(['manual_status' => 'closed_early', 'manual_at' => '2027-12-01 07:00:00+00']);

    expect(syncRun())->toBe(1);
    expect(steps($window))->toBe(['scheduled>closed']);
    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Closed);
});

it('moves into grace at once when an administrator closes an open window early', function () {
    $clock = FakeClock::at('2027-12-05 09:00:00+00');
    $window = syncWindow();
    syncRun();

    $window->update(['manual_status' => 'closed_early', 'manual_at' => '2027-12-05 12:00:00+00']);

    $clock->to('2027-12-05 12:01:00+00');
    expect(syncRun())->toBe(1);
    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Grace);

    $clock->to('2027-12-05 12:05:00+00');
    syncRun();

    expect(steps($window))->toBe(['scheduled>open', 'open>grace', 'grace>closed']);
});

it('opens a window again when an early close is undone, dated by the manual change', function () {
    $clock = FakeClock::at('2027-12-05 09:00:00+00');
    $window = syncWindow(['manual_status' => 'closed_early', 'manual_at' => '2027-12-05 10:00:00+00']);

    $clock->to('2027-12-05 11:00:00+00');
    syncRun();
    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Closed);

    $window->update(['manual_status' => 'reopened', 'manual_at' => '2027-12-05 11:30:00+00']);
    $clock->to('2027-12-05 11:31:00+00');

    expect(syncRun())->toBe(1);

    $last = WindowTransition::where('window_id', $window->id)->orderByDesc('id')->firstOrFail();

    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Open);
    expect($last->from_state)->toBe(WindowState::Closed);
    expect($last->to_state)->toBe(WindowState::Open);
    expect($last->due_at->utc()->format('Y-m-d H:i:s'))->toBe('2027-12-05 11:30:00');
});

it('keeps windows apart: each changes at its own time', function () {
    $clock = FakeClock::at('2027-12-02 12:00:00+00');
    $stage = syncStage();
    $early = Window::create(['stage_id' => $stage->id, 'kind' => 'registration', 'opens_at' => '2027-12-01 08:00:00+00', 'closes_at' => '2027-12-20 08:00:00+00']);
    $late = Window::create(['stage_id' => $stage->id, 'kind' => 'voting', 'opens_at' => '2027-12-05 08:00:00+00', 'closes_at' => '2027-12-20 08:00:00+00']);

    expect(syncRun())->toBe(1);
    expect(Window::findOrFail($early->id)->state)->toBe(WindowState::Open);
    expect(Window::findOrFail($late->id)->state)->toBe(WindowState::Scheduled);

    $clock->to('2027-12-05 08:00:00+00');
    expect(syncRun())->toBe(1);
    expect(Window::findOrFail($late->id)->state)->toBe(WindowState::Open);
});

it('leaves a window alone when another node moved it first, and writes nothing twice', function () {
    FakeClock::at('2027-12-02 12:00:00+00');
    $window = syncWindow();

    // The other node gets in between this one reading the window and saving the change.
    Window::retrieved(fn (Window $found) => DB::table('windows')->where('id', $found->id)->update(['state' => 'open']));

    try {
        expect(syncRun())->toBe(0);
    } finally {
        Window::flushEventListeners();
    }

    expect(steps($window))->toBe([]);
    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Open);
});

it('announces each change so countdowns can refresh, and stays quiet when nothing changed', function () {
    Event::fake([WindowStateChanged::class]);
    $clock = FakeClock::at('2027-12-02 12:00:00+00');
    $window = syncWindow();

    syncRun();
    Event::assertDispatched(WindowStateChanged::class, fn (WindowStateChanged $event) => $event->window->is($window) && $event->from === WindowState::Scheduled && $event->to === WindowState::Open);

    syncRun();
    Event::assertDispatchedTimes(WindowStateChanged::class, 1);

    $clock->to('2027-12-10 18:00:00+00');
    syncRun();
    Event::assertDispatchedTimes(WindowStateChanged::class, 2);
});

it('rolls the state back if a change cannot be written down', function () {
    FakeClock::at('2027-12-02 12:00:00+00');
    $window = syncWindow();
    DB::statement('ALTER TABLE window_transitions ADD CONSTRAINT window_transitions_refuse_all CHECK (false)');

    expect(fn () => syncRun())->toThrow(QueryException::class);
    expect(Window::findOrFail($window->id)->state)->toBe(WindowState::Scheduled);
});

it('refuses a transition the database should not hold', function (string $from, string $to) {
    $window = syncWindow();

    DB::table('window_transitions')->insert(['window_id' => $window->id, 'from_state' => $from, 'to_state' => $to, 'due_at' => '2027-12-01 08:00:00+00', 'changed_at' => '2027-12-01 08:00:00+00']);
})->with([
    'the same state twice' => ['open', 'open'],
    'an unknown state' => ['open', 'paused'],
    'an unknown start' => ['halfway', 'open'],
])->throws(QueryException::class);

it('does not let a window be deleted while its history exists', function () {
    FakeClock::at('2027-12-02 12:00:00+00');
    $window = syncWindow();
    syncRun();

    expect(fn () => $window->delete())->toThrow(QueryException::class);
});

it('runs from the command line and says how many windows changed', function () {
    FakeClock::at('2027-12-02 12:00:00+00');
    syncWindow();

    foreach ([1, 0] as $changed) {
        $command = artisan('windows:sync');
        assert($command instanceof PendingCommand);
        $command->expectsOutput("$changed window(s) changed state.")->assertSuccessful();
    }
});

it('is scheduled every minute, on one node, and never twice at once', function () {
    $task = collect(app(Schedule::class)->events())->first(fn (ScheduledEvent $event) => $event->description === 'windows');

    expect($task)->toBeInstanceOf(ScheduledEvent::class);
    expect($task?->expression)->toBe('* * * * *');
    expect($task?->onOneServer)->toBeTrue();
    expect($task?->withoutOverlapping)->toBeTrue();
    expect($task?->command)->toContain('windows:sync');
});
