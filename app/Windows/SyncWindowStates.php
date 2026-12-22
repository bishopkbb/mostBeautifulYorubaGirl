<?php

namespace App\Windows;

use App\Models\Window;
use App\Models\WindowState;
use App\Models\WindowTransition;
use App\Time\Clock;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Brings the recorded state of every window up to the database clock and writes down each step it took.
 *
 * Several scheduler nodes may run this at once: a window is moved with `update ... where state = <the state we read>`, and
 * zero rows changed means someone else moved it first, which is not an error. If the scheduler was down for a while a window
 * may have passed several states: each one is recorded with the instant it should have begun, so a lateness can be seen.
 */
final class SyncWindowStates
{
    public function __construct(private readonly Clock $clock) {}

    /** @return int The number of windows that changed state */
    public function __invoke(): int
    {
        $now = $this->clock->now();
        $moved = [];

        // A closed window can come back (a manual early close that is undone), so every window is looked at. There are few.
        Window::query()->orderBy('id')->each(function (Window $window) use ($now, &$moved) {
            $from = $window->state;
            $to = $window->stateAt($now);

            if ($from !== $to && $this->move($window, $from, $to, $now)) {
                $moved[] = [$window, $from, $to];
            }
        });

        foreach ($moved as [$window, $from, $to]) {
            WindowStateChanged::dispatch($window, $from, $to);
        }

        return count($moved);
    }

    private function move(Window $window, WindowState $from, WindowState $to, CarbonImmutable $now): bool
    {
        return DB::transaction(function () use ($window, $from, $to, $now) {
            $changed = DB::table('windows')
                ->where('id', $window->id)
                ->where('state', $from->value)
                ->update(['state' => $to->value, 'state_changed_at' => $now->format('Y-m-d H:i:sP')]);

            if ($changed === 0) {
                return false;
            }

            $previous = $from;
            foreach ($this->steps($window, $from, $to, $now) as [$step, $due]) {
                WindowTransition::create(['window_id' => $window->id, 'from_state' => $previous, 'to_state' => $step, 'due_at' => $due, 'changed_at' => $now]);
                $previous = $step;
            }

            return true;
        });
    }

    /**
     * The states passed on the way, each with the instant it began. Going forward that is every state the window really has
     * between the two; going back (a manual early close undone) it is a single step, dated by the manual change.
     *
     * @return list<array{WindowState, CarbonImmutable}>
     */
    private function steps(Window $window, WindowState $from, WindowState $to, CarbonImmutable $now): array
    {
        if ($to->order() < $from->order()) {
            return [[$to, $window->manual_at ?? $now]];
        }

        $steps = [];
        foreach (WindowState::cases() as $state) {
            $due = $window->enteredAt($state);

            if ($state->order() > $from->order() && $state->order() <= $to->order() && $due !== null) {
                $steps[] = [$state, $due];
            }
        }

        return $steps === [] ? [[$to, $now]] : $steps;
    }
}
