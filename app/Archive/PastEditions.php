<?php

namespace App\Archive;

use App\Time\Dates;
use Carbon\CarbonImmutable;

/**
 * The editions on the Past Editions page, from `site.archive`, in the language of the page. The queen and the runners-up are
 * named only when `placings.consent` is exactly true, which stands for the contract each of them signed (D-43): without it
 * no name is passed to the page at all.
 *
 * @phpstan-type Person array{name: string, title: string}
 * @phpstan-type Edition array{year: int, number: int, image: string, alt: string, queen: Person|null, first: Person|null, second: Person|null, others: list<Person>, finale: string|null, video: string|null, strip: list<array{file: string, alt: string}>}
 */
final class PastEditions
{
    /**
     * The editions that have no album yet and show as a placeholder, in order, never one that is already in the archive, each
     * with its year when it is known.
     *
     * @return list<array{number: int, year: int|null}>
     */
    public function pending(): array
    {
        $shown = array_column($this->all(), 'number');
        $years = config()->array('site.archive_years');
        $numbers = [];

        foreach (config()->array('site.archive_pending') as $number) {
            if (is_int($number) && ! in_array($number, $shown, true)) {
                $numbers[] = $number;
            }
        }

        sort($numbers);

        return array_map(fn (int $number) => ['number' => $number, 'year' => is_int($years[$number] ?? null) ? $years[$number] : null], $numbers);
    }

    /** @return list<Edition> */
    public function all(): array
    {
        $locale = app()->getLocale();
        $photos = [];

        foreach (config()->array('site.gallery') as $photo) {
            if (is_array($photo) && is_string($photo['file'] ?? null) && is_array($photo['alt'] ?? null)) {
                $alt = $photo['alt'][$locale] ?? $photo['alt']['en'] ?? '';
                $photos[$photo['file']] = is_string($alt) ? $alt : '';
            }
        }

        $editions = [];

        foreach (config()->array('site.archive') as $entry) {
            if (! is_array($entry) || ! is_int($entry['year'] ?? null) || ! is_int($entry['edition'] ?? null) || ! is_string($entry['image'] ?? null) || ! is_array($entry['alt'] ?? null)) {
                continue;
            }

            $alt = $entry['alt'][$locale] ?? $entry['alt']['en'] ?? '';
            $strip = [];

            foreach (is_array($entry['strip'] ?? null) ? $entry['strip'] : [] as $file) {
                if (is_string($file) && isset($photos[$file])) {
                    $strip[] = ['file' => $file, 'alt' => $photos[$file]];
                }
            }

            $placings = is_array($entry['placings'] ?? null) && ($entry['placings']['consent'] ?? false) === true ? $entry['placings'] : [];
            $video = $entry['video'] ?? null;

            $editions[] = [
                'year' => $entry['year'],
                'number' => $entry['edition'],
                'image' => $entry['image'],
                'alt' => is_string($alt) ? $alt : '',
                'queen' => $this->person($placings['queen'] ?? null),
                'first' => $this->person($placings['first'] ?? null),
                'second' => $this->person($placings['second'] ?? null),
                'others' => $this->others($placings['others'] ?? null),
                'finale' => $this->finale($entry['finale'] ?? null),
                'video' => is_string($video) && str_starts_with($video, 'https://') ? $video : null,
                'strip' => $strip,
            ];
        }

        usort($editions, fn (array $first, array $second) => $second['year'] <=> $first['year']);

        return $editions;
    }

    /** @return Person|null */
    private function person(mixed $place): ?array
    {
        if (! is_array($place) || ! is_string($place['name'] ?? null) || $place['name'] === '') {
            return null;
        }

        return ['name' => $place['name'], 'title' => is_string($place['title'] ?? null) ? $place['title'] : ''];
    }

    /**
     * The other titles of a finale, in the order given, each only if it has a name.
     *
     * @return list<Person>
     */
    private function others(mixed $others): array
    {
        $people = [];

        foreach (is_array($others) ? $others : [] as $place) {
            $person = $this->person($place);

            if ($person !== null) {
                $people[] = $person;
            }
        }

        return $people;
    }

    /** The date and the place of the finale as one line, whichever of the two are known. */
    private function finale(mixed $finale): ?string
    {
        if (! is_array($finale)) {
            return null;
        }

        $parts = [];

        if (is_string($finale['date'] ?? null)) {
            $parts[] = Dates::readable(CarbonImmutable::parse($finale['date'], Dates::ZONE), false);
        }

        if (is_string($finale['venue'] ?? null) && $finale['venue'] !== '') {
            $parts[] = $finale['venue'];
        }

        return $parts === [] ? null : implode(' · ', $parts);
    }
}
