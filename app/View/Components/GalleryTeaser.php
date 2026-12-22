<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** A row of photographs and videos from past finales, with a way into the whole gallery. */
final class GalleryTeaser extends Component
{
    /**
     * @return list<array{src: string, small: string, alt: string, year: ?int, url: ?string, label: string, site: string}>
     */
    private function items(): array
    {
        $locale = app()->getLocale();
        $items = [];

        foreach (config()->array('site.gallery') as $entry) {
            if (! is_array($entry) || ! is_string($entry['file'] ?? null) || ! is_array($entry['alt'] ?? null)) {
                continue;
            }

            $alt = $entry['alt'][$locale] ?? $entry['alt']['en'] ?? '';
            $url = $entry['url'] ?? null;
            $year = $entry['year'] ?? null;
            $label = ($entry['label'] ?? 'highlights') === 'results' ? 'results' : 'highlights';

            $items[] = [
                'src' => asset("images/gallery/{$entry['file']}.webp"),
                'small' => asset("images/gallery/{$entry['file']}-sm.webp"),
                'alt' => is_string($alt) ? $alt : '',
                'year' => is_int($year) ? $year : null,
                'url' => is_string($url) && str_starts_with($url, 'https://') ? $url : null,
                'label' => $label,
                'site' => is_string($url) && str_contains($url, 'facebook.com') ? 'facebook' : 'instagram',
            ];
        }

        return $items;
    }

    public function render(): View
    {
        return view('components.gallery-teaser', [
            'items' => $this->items(),
            'gallery' => url('/'.app()->getLocale().'/gallery'),
        ]);
    }
}
