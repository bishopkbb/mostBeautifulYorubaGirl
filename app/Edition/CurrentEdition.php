<?php

namespace App\Edition;

use App\Models\Edition;
use App\Models\Event;
use App\Models\Stage;
use App\Models\Window;
use App\Models\WindowState;
use App\Time\Dates;
use Carbon\CarbonImmutable;

/**
 * What the Edition page shows: the current edition with its stages, their events and their windows. The state of a window
 * is worked out here from its own times and the clock the caller gives, never read from the stored state, so the page
 * agrees with checkout even when the scheduler is late (I-06).
 *
 * @phpstan-type WindowCard array{kind: string, state: string, badge: string, note: string|null, opens: string, closes: string, target: string|null, countdown: string|null}
 * @phpstan-type EventRow array{name: string, venue: string, when: string}
 * @phpstan-type StageBlock array{kind: string, name: string, events: list<EventRow>, windows: list<WindowCard>}
 * @phpstan-type Page array{name: string, year: int, dates: string|null, now: string, stages: list<StageBlock>}
 */
final class CurrentEdition
{
    /** The newest edition that has been published, or null when there is none yet. */
    public function find(): ?Edition
    {
        return Edition::query()->whereIn('status', ['published', 'live'])->orderByDesc('year')->orderByDesc('id')->first();
    }

    /** @return Page */
    public function page(Edition $edition, CarbonImmutable $now): array
    {
        $stages = $edition->stages()->with('events')->get();
        $windows = Window::query()->with('event')->whereIn('stage_id', $stages->modelKeys())->orderBy('opens_at')->orderBy('id')->get();
        $blocks = [];

        foreach ($stages as $stage) {
            $blocks[] = [
                'kind' => $this->stageKind($stage),
                'name' => $stage->name->text(),
                'events' => array_values($stage->events->map(fn (Event $event) => ['name' => $event->name->text(), 'venue' => $event->venue, 'when' => Dates::readable($event->starts_at)])->all()),
                'windows' => array_values($windows->where('stage_id', $stage->id)->map(fn (Window $window) => $this->card($window, $now))->all()),
            ];
        }

        return [
            'name' => $edition->name->text(),
            'year' => $edition->year,
            'dates' => $this->range($edition),
            'now' => $now->toIso8601String(),
            'stages' => $blocks,
        ];
    }

    private function range(Edition $edition): ?string
    {
        if ($edition->starts_on === null || $edition->ends_on === null) {
            return null;
        }

        return $this->text(__('ui.edition_dates', ['from' => Dates::readable($edition->starts_on, false), 'to' => Dates::readable($edition->ends_on, false)]));
    }

    /** @return WindowCard */
    private function card(Window $window, CarbonImmutable $now): array
    {
        $state = $window->stateAt($now);

        return [
            'kind' => $this->windowKind($window),
            'state' => $state->value,
            'badge' => match ($state) {
                WindowState::Scheduled => $this->text(__('ui.edition_state_scheduled')),
                WindowState::Open => $this->text(__('ui.edition_state_open')),
                WindowState::Grace => $this->text(__('ui.edition_state_grace')),
                WindowState::Closed => $this->text(__('ui.edition_state_closed')),
            },
            'note' => match ($state) {
                WindowState::Grace => $this->text(__('ui.edition_note_grace')),
                WindowState::Closed => $this->text(__('ui.edition_note_closed')),
                default => null,
            },
            'opens' => Dates::readable($window->opens_at),
            'closes' => Dates::readable($window->endsAt()),
            'target' => match ($state) {
                WindowState::Scheduled => $window->opens_at->toIso8601String(),
                WindowState::Open => $window->endsAt()->toIso8601String(),
                default => null,
            },
            'countdown' => match ($state) {
                WindowState::Scheduled => $this->text(__('ui.edition_countdown_opens')),
                WindowState::Open => $this->text(__('ui.edition_countdown_closes')),
                default => null,
            },
        ];
    }

    private function windowKind(Window $window): string
    {
        $event = $window->event?->name->text();

        return match ($window->kind) {
            'registration' => $this->text(__('ui.edition_kind_registration')),
            'voting' => $this->text(__('ui.edition_kind_voting')),
            default => $event === null ? $this->text(__('ui.edition_kind_tickets')) : $this->text(__('ui.edition_kind_tickets_for', ['event' => $event])),
        };
    }

    private function stageKind(Stage $stage): string
    {
        return match ($stage->kind) {
            'auditions' => $this->text(__('ui.edition_stage_auditions')),
            'camp' => $this->text(__('ui.edition_stage_camp')),
            'finale' => $this->text(__('ui.edition_stage_finale')),
            default => $this->text(__('ui.edition_stage_other')),
        };
    }

    /** A translation is a string, or when a key is missing the key itself: never an array or nothing. */
    private function text(mixed $translated): string
    {
        return is_string($translated) ? $translated : '';
    }
}
