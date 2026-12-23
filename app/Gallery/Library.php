<?php

namespace App\Gallery;

/**
 * What the Gallery page shows: the photographs of `config/gallery.php`, newest finale first and in their own order inside
 * each, and the videos of `site.gallery`. A photograph without a description of its own is described by which photograph
 * of which finale it is, in the language of the page.
 *
 * @phpstan-type Photo array{edition: int, name: string, number: int, total: int, alt: string, caption: string, small: string, large: string, small_size: array{int, int}, large_size: array{int, int}}
 * @phpstan-type Video array{url: string, image: string, alt: string, results: bool, facebook: bool}
 */
final class Library
{
    /** @return list<Photo> */
    public function photos(): array
    {
        $locale = app()->getLocale();
        $entries = [];

        foreach (config()->array('gallery.photos') as $entry) {
            if (is_array($entry) && is_int($entry['edition'] ?? null) && is_string($entry['name'] ?? null) && $this->size($entry['sm'] ?? null) !== null && $this->size($entry['lg'] ?? null) !== null) {
                $entries[] = $entry;
            }
        }

        $totals = array_count_values(array_column($entries, 'edition'));
        $counted = [];
        $photos = [];

        foreach ($entries as $entry) {
            $edition = $entry['edition'];
            $counted[$edition] = ($counted[$edition] ?? 0) + 1;
            $own = is_array($entry['alt'] ?? null) ? ($entry['alt'][$locale] ?? $entry['alt']['en'] ?? null) : null;
            $caption = $this->text(__('ui.gallery_finale', ['year' => $edition]));

            $photos[] = [
                'edition' => $edition,
                'name' => $entry['name'],
                'number' => $counted[$edition],
                'total' => $totals[$edition],
                'alt' => is_string($own) ? $own : $this->text(__('ui.gallery_alt', ['number' => $counted[$edition], 'total' => $totals[$edition], 'year' => $edition])),
                'caption' => $caption,
                'small' => asset("images/gallery/photos/{$entry['name']}-sm.webp"),
                'large' => asset("images/gallery/photos/{$entry['name']}-lg.webp"),
                'small_size' => $this->size($entry['sm']) ?? [1, 1],
                'large_size' => $this->size($entry['lg']) ?? [1, 1],
            ];
        }

        usort($photos, fn (array $first, array $second) => [$second['edition'], $first['number']] <=> [$first['edition'], $second['number']]);

        return $photos;
    }

    /**
     * The years that have photographs, newest first.
     *
     * @return list<int>
     */
    public function editions(): array
    {
        $years = array_values(array_unique(array_column($this->photos(), 'edition')));
        rsort($years);

        return $years;
    }

    /** @return list<Video> */
    public function videos(): array
    {
        $locale = app()->getLocale();
        $videos = [];

        foreach (config()->array('site.gallery') as $entry) {
            $url = is_array($entry) ? ($entry['url'] ?? null) : null;

            if (! is_array($entry) || ! is_string($entry['file'] ?? null) || ! is_string($url) || ! str_starts_with($url, 'https://')) {
                continue;
            }

            $alt = is_array($entry['alt'] ?? null) ? ($entry['alt'][$locale] ?? $entry['alt']['en'] ?? '') : '';

            $videos[] = [
                'url' => $url,
                'image' => $entry['file'],
                'alt' => is_string($alt) ? $alt : '',
                'results' => ($entry['label'] ?? '') === 'results',
                'facebook' => str_contains($url, 'facebook.com'),
            ];
        }

        return $videos;
    }

    /** @return array{int, int}|null */
    private function size(mixed $size): ?array
    {
        return is_array($size) && is_int($size[0] ?? null) && is_int($size[1] ?? null) && $size[0] > 0 && $size[1] > 0 ? [$size[0], $size[1]] : null;
    }

    private function text(mixed $translated): string
    {
        return is_string($translated) ? $translated : '';
    }
}
