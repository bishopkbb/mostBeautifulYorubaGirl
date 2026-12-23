<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * The main menu. Groups open as dropdowns, as on the Miss Nigeria site the owner chose as the model.
 * The page list is a proposal from the architecture's public pages (4.1) until the owner approves it.
 *
 * @phpstan-type Link array{label: string, url: string, current: bool}
 * @phpstan-type Entry array{label: string, url: string, current: bool, children: list<Link>}
 */
final class Navbar extends Component
{
    /** Each language is named in itself, as the visible text of the link that switches to it. */
    public const LANGUAGE_NAMES = ['en' => 'English', 'yo' => 'Yorùbá'];

    public function __construct(public bool $overlay = false) {}

    /** @return list<Entry> */
    public function items(): array
    {
        return array_values(array_map(fn (array $entry) => $this->entry($entry), [
            ['label' => __('ui.nav_about'), 'children' => [
                ['label' => __('ui.nav_story'), 'path' => 'about'],
                ['label' => __('ui.nav_rules'), 'path' => 'rules'],
                ['label' => __('ui.nav_archive'), 'path' => 'archive'],
            ]],
            ['label' => __('ui.nav_competition'), 'children' => [
                ['label' => __('ui.nav_edition'), 'path' => 'edition'],
                ['label' => __('ui.nav_contestants'), 'path' => 'contestants'],
                ['label' => __('ui.nav_tickets'), 'path' => 'tickets'],
                ['label' => __('ui.nav_apply'), 'path' => 'account/register'],
            ]],
            ['label' => __('ui.nav_business'), 'children' => [
                ['label' => __('ui.nav_sponsorship'), 'path' => 'business'],
                ['label' => __('ui.nav_services'), 'path' => 'services'],
            ]],
            ['label' => __('ui.nav_gallery'), 'path' => 'gallery'],
            ['label' => __('ui.nav_blog'), 'path' => 'blog'],
        ]));
    }

    /**
     * The same page in each language, so the switch never loses the visitor's place.
     *
     * @return array<string, string>
     */
    public function languageLinks(): array
    {
        $locales = array_filter(config()->array('app.locales'), is_string(...));
        $rest = $this->pathWithoutLanguage();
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
        return view('components.navbar', [
            'items' => $this->items(),
            'languages' => $this->languageLinks(),
            'languageNames' => self::LANGUAGE_NAMES,
            'socials' => $this->socials(),
            'home' => url('/'.app()->getLocale()),
            'login' => url('/'.app()->getLocale().'/account/login'),
            'contact' => url('/'.app()->getLocale().'/contact'),
            'onContact' => $this->pathWithoutLanguage() === 'contact',
        ]);
    }

    /**
     * @param  array{label: string, path?: string, url?: string, children?: list<array{label: string, path?: string, url?: string}>}  $entry
     * @return Entry
     */
    private function entry(array $entry): array
    {
        $children = array_map(fn (array $child) => $this->link($child), $entry['children'] ?? []);

        return [
            'label' => $entry['label'],
            'url' => $children === [] ? $this->link($entry)['url'] : '',
            'current' => $children === [] ? $this->link($entry)['current'] : in_array(true, array_column($children, 'current'), true),
            'children' => $children,
        ];
    }

    /**
     * @param  array{label: string, path?: string, url?: string}  $page
     * @return Link
     */
    private function link(array $page): array
    {
        if (isset($page['url'])) {
            return ['label' => $page['label'], 'url' => url($page['url']), 'current' => false];
        }

        $path = $page['path'] ?? '';
        $here = $this->pathWithoutLanguage();

        return [
            'label' => $page['label'],
            'url' => url('/'.app()->getLocale().'/'.$path),
            'current' => $path === $here || str_starts_with($here, $path.'/'),
        ];
    }

    private function pathWithoutLanguage(): string
    {
        $parts = array_values(array_filter(explode('/', request()->path()), fn (string $part) => $part !== ''));

        if (in_array($parts[0] ?? null, config()->array('app.locales'), true)) {
            array_shift($parts);
        }

        return implode('/', $parts);
    }
}
