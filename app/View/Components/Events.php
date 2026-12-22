<?php

namespace App\View\Components;

use App\Tickets\UpcomingEvents;
use Carbon\CarbonImmutable;
use Illuminate\View\Component;
use Illuminate\View\View;

/** The events still to come, soonest first, and a countdown to the first of them. Only whether tickets are available is shown, never how many. */
final class Events extends Component
{
    public function render(): View
    {
        return view('components.events', [
            'events' => app(UpcomingEvents::class)->all(),
            'now' => CarbonImmutable::now()->toIso8601String(),
            'tickets' => url('/'.app()->getLocale().'/tickets'),
        ]);
    }
}
