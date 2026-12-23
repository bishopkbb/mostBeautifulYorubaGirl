<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** The sponsors and partners strip. An entry without a logo is a placeholder slot, never a made-up brand. */
final class Sponsors extends Component
{
    /** @param  bool  $cta  Whether the box that invites a brand to become a sponsor is shown; the Sponsorship page says it without it. */
    public function __construct(public bool $cta = true) {}

    /**
     * @return list<array{name: string, logo: ?string, url: ?string}>
     */
    private function sponsors(): array
    {
        $sponsors = [];

        foreach (config()->array('site.sponsors') as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $logo = $entry['logo'] ?? null;
            $name = $entry['name'] ?? null;
            $url = $entry['url'] ?? null;
            $real = is_string($logo) && is_string($name) && $name !== '' && is_file(public_path($logo));

            $sponsors[] = [
                'name' => $real ? $name : '',
                'logo' => $real ? asset($logo) : null,
                'url' => $real && is_string($url) && str_starts_with($url, 'https://') ? $url : null,
            ];
        }

        return $sponsors;
    }

    public function render(): View
    {
        return view('components.sponsors', [
            'sponsors' => $this->sponsors(),
            'business' => url('/'.app()->getLocale().'/business'),
        ]);
    }
}
