<?php

namespace App\Http\Controllers;

use App\Tickets\UpcomingEvents;
use Illuminate\Contracts\View\View;

/** The events with tickets to come and what can be bought for each. */
final class TicketsController
{
    public function __invoke(UpcomingEvents $events): View
    {
        return view('tickets', ['events' => $events->all()]);
    }
}
