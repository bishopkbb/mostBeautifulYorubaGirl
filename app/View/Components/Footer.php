<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * The foot of every public page. It draws its page lists, social links and language links from the main menu, so the two
 * can never disagree about a page or an address.
 */
final class Footer extends Component
{
    public function render(): View
    {
        $menu = new Navbar;
        $locale = app()->getLocale();
        $groups = [];
        $more = [];

        foreach ($menu->items() as $entry) {
            if ($entry['children'] === []) {
                $more[] = ['label' => $entry['label'], 'url' => $entry['url']];
            } else {
                $groups[] = ['label' => $entry['label'], 'links' => array_map(fn (array $link) => ['label' => $link['label'], 'url' => $link['url']], $entry['children'])];
            }
        }

        return view('components.footer', [
            'groups' => $groups,
            'more' => $more,
            'socials' => $menu->socials(),
            'languages' => $menu->languageLinks(),
            'languageNames' => Navbar::LANGUAGE_NAMES,
            'email' => config()->string('site.contact.email'),
            'phone' => config()->string('site.contact.phone'),
            'home' => url("/$locale"),
            'apply' => url("/$locale/account/register"),
            'login' => url("/$locale/account/login"),
            'privacy' => url("/$locale/privacy"),
            'terms' => url("/$locale/terms"),
            'year' => now()->year,
        ]);
    }
}
