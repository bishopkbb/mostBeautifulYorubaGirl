<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** The quotes of the carousel in the language of the page, each with the role of the speaker. (Private on purpose: a public method of a component is also handed to the view under its own name.) */
final class Testimonials extends Component
{
    /**
     * @return list<array{quote: string, role: string, sample: bool}>
     */
    private function quotes(): array
    {
        $locale = app()->getLocale();
        $quotes = [];

        foreach (config()->array('site.testimonials') as $entry) {
            if (! is_array($entry) || ! is_array($entry['quote'] ?? null) || ! is_array($entry['role'] ?? null)) {
                continue;
            }

            $quote = $entry['quote'][$locale] ?? $entry['quote']['en'] ?? '';
            $role = $entry['role'][$locale] ?? $entry['role']['en'] ?? '';

            if (is_string($quote) && $quote !== '' && is_string($role)) {
                $quotes[] = ['quote' => $quote, 'role' => $role, 'sample' => (bool) ($entry['placeholder'] ?? false)];
            }
        }

        return $quotes;
    }

    public function render(): View
    {
        return view('components.testimonials', ['quotes' => $this->quotes()]);
    }
}
