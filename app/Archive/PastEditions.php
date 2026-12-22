<?php

namespace App\Archive;

/**
 * The editions on the Past Editions page, from `site.archive`, in the language of the page. A winner is named only when
 * her consent is on record (D-43): a name with no consent, or a consent that is not exactly true, is dropped here.
 *
 * @phpstan-type Edition array{year: int, number: int, image: string, alt: string, winner: string|null, strip: list<array{file: string, alt: string}>}
 */
final class PastEditions
{
    /**
     * The numbers of the editions that have no album yet and show as a placeholder, in order, never one that is already in
     * the archive.
     *
     * @return list<int>
     */
    public function pending(): array
    {
        $shown = array_column($this->all(), 'number');
        $pending = [];

        foreach (config()->array('site.archive_pending') as $number) {
            if (is_int($number) && ! in_array($number, $shown, true)) {
                $pending[] = $number;
            }
        }

        sort($pending);

        return $pending;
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

            $winner = $entry['winner'] ?? null;
            $named = is_array($winner) && ($winner['consent'] ?? false) === true && is_string($winner['name'] ?? null) && $winner['name'] !== '' ? $winner['name'] : null;

            $editions[] = ['year' => $entry['year'], 'number' => $entry['edition'], 'image' => $entry['image'], 'alt' => is_string($alt) ? $alt : '', 'winner' => $named, 'strip' => $strip];
        }

        usort($editions, fn (array $first, array $second) => $second['year'] <=> $first['year']);

        return $editions;
    }
}
