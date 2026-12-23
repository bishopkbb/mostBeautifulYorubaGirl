<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** The full-screen opening of the home page: a looping video behind centred words, as on the model site. */
final class Hero extends Component
{
    /**
     * The video's address, or null when the file is not there, in which case the poster stands alone.
     * Private on purpose: a public method of a component is also handed to the view under its own name.
     */
    private function video(): ?string
    {
        $path = config()->string('site.hero.video');

        return is_file(public_path($path)) ? asset($path) : null;
    }

    public function render(): View
    {
        return view('components.hero', [
            'video' => $this->video(),
            'poster' => asset(config()->string('site.hero.poster')),
            'register' => url('/'.app()->getLocale().'/account/register'),
            'contestants' => url('/'.app()->getLocale().'/contestants'),
        ]);
    }
}
