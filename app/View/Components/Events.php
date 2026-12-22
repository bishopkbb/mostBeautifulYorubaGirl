<?php

namespace App\View\Components;

use Carbon\CarbonImmutable;
use Illuminate\View\Component;
use Illuminate\View\View;

/** The events still to come, soonest first, and a countdown to the first of them. Only whether tickets are available is shown, never how many. */
final class Events extends Component
{
    private const ZONE = 'Africa/Lagos';

    /**
     * @return list<array{title: string, date: string, starts_at: string, available: bool, sample: bool}>
     */
    public function upcoming(): array
    {
        $now = CarbonImmutable::now();
        $locale = app()->getLocale();
        $events = [];

        foreach (config()->array('site.events') as $event) {
            if (! is_array($event) || ! is_array($event['title'] ?? null) || ! is_string($event['starts_at'] ?? null)) {
                continue;
            }

            $start = CarbonImmutable::parse($event['starts_at'], self::ZONE);

            if ($start->lessThanOrEqualTo($now)) {
                continue;
            }

            $title = $event['title'][$locale] ?? $event['title']['en'] ?? '';

            $events[] = [
                'title' => is_string($title) ? $title : '',
                'date' => $this->date($start, $locale),
                'starts_at' => $start->toIso8601String(),
                'available' => ($event['tickets'] ?? '') === 'available',
                'sample' => (bool) ($event['placeholder'] ?? false),
            ];
        }

        usort($events, fn (array $first, array $second) => $first['starts_at'] <=> $second['starts_at']);

        return $events;
    }

    /** The date and the hour in the language of the page. The Yoruba month names of the date library double a tone mark, which is collapsed here. */
    private function date(CarbonImmutable $start, string $locale): string
    {
        $local = $start->locale($locale);
        assert($local instanceof CarbonImmutable);

        $text = (string) preg_replace('/(\x{0300}|\x{0301}|\x{0323})\1+/u', '$1', $local->translatedFormat('j F Y, H:i'));

        $composed = \Normalizer::normalize($text, \Normalizer::FORM_C);

        return is_string($composed) ? $composed : $text;
    }

    public function render(): View
    {
        return view('components.events', [
            'events' => $this->upcoming(),
            'now' => CarbonImmutable::now()->toIso8601String(),
            'tickets' => url('/'.app()->getLocale().'/tickets'),
        ]);
    }
}
