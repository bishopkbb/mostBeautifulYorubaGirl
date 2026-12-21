<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

final class Topbar extends Component
{
    /**
     * The same page in each language, so the switch never loses the visitor's place.
     *
     * @return array<string, string>
     */
    public function languageLinks(): array
    {
        $locales = array_filter(config()->array('app.locales'), is_string(...));
        $parts = array_values(array_filter(explode('/', request()->path()), fn (string $part) => $part !== ''));

        if (in_array($parts[0] ?? null, $locales, true)) {
            array_shift($parts);
        }

        $rest = implode('/', $parts);
        $links = [];

        foreach ($locales as $locale) {
            $links[$locale] = url("/$locale".($rest === '' ? '' : "/$rest"));
        }

        return $links;
    }

    /** @return list<array{icon: string, label: string, url: string}> */
    public function socials(): array
    {
        return [
            ['icon' => 'instagram', 'label' => __('ui.instagram'), 'url' => config()->string('site.social.instagram')],
            ['icon' => 'facebook', 'label' => __('ui.facebook'), 'url' => config()->string('site.social.facebook')],
            ['icon' => 'x', 'label' => __('ui.x'), 'url' => config()->string('site.social.x')],
        ];
    }

    public function render(): View
    {
        return view('components.topbar', ['languages' => $this->languageLinks(), 'socials' => $this->socials()]);
    }
}
