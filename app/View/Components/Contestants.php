<?php

namespace App\View\Components;

use App\Contestants\Roster;
use Illuminate\View\Component;
use Illuminate\View\View;

/** The first few contestants, as the home page shows them. */
final class Contestants extends Component
{
    public function render(): View
    {
        return view('components.contestants', ['cards' => app(Roster::class)->featured()]);
    }
}
