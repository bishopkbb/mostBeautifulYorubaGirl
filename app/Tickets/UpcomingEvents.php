<?php

namespace App\Tickets;

use App\Time\Dates;
use Carbon\CarbonImmutable;

/**
 * The events still to come, soonest first, from `site.events`, in the language of the page. Only whether tickets are
 * available is ever shown, never how many are left: for the whole event, and optionally for each category.
 *
 * @phpstan-type Event array{title: string, date: string, starts_at: string, venue: string|null, available: bool, categories: array<string, bool>, sample: bool}
 */
final class UpcomingEvents
{
    /** @return list<Event> */
    public function all(?CarbonImmutable $now = null): array
    {
        $now ??= CarbonImmutable::now();
        $locale = app()->getLocale();
        $events = [];

        foreach (config()->array('site.events') as $event) {
            if (! is_array($event) || ! is_array($event['title'] ?? null) || ! is_string($event['starts_at'] ?? null)) {
                continue;
            }

            $start = CarbonImmutable::parse($event['starts_at'], Dates::ZONE);

            if ($start->lessThanOrEqualTo($now)) {
                continue;
            }

            $title = $event['title'][$locale] ?? $event['title']['en'] ?? '';
            $available = ($event['tickets'] ?? '') === 'available';
            $venue = $event['venue'] ?? null;

            $events[] = [
                'title' => is_string($title) ? $title : '',
                'date' => Dates::readable($start),
                'starts_at' => $start->toIso8601String(),
                'venue' => is_string($venue) && $venue !== '' ? $venue : null,
                'available' => $available,
                'categories' => $this->categories($event['categories'] ?? null, $available),
                'sample' => (bool) ($event['placeholder'] ?? false),
            ];
        }

        usort($events, fn (array $first, array $second) => $first['starts_at'] <=> $second['starts_at']);

        return $events;
    }

    /**
     * Whether each category of ticket is available. A category that the event does not mention follows the event as a whole.
     *
     * @return array<string, bool>
     */
    private function categories(mixed $given, bool $default): array
    {
        $available = [];

        foreach (['general', 'vip', 'table'] as $key) {
            $state = is_array($given) ? ($given[$key] ?? null) : null;
            $available[$key] = $state === null ? $default : $state === 'available';
        }

        return $available;
    }
}
