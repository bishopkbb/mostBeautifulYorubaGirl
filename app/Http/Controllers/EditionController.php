<?php

namespace App\Http\Controllers;

use App\Edition\CurrentEdition;
use App\Time\Clock;
use Illuminate\Contracts\View\View;

/** The current edition: its stages, events and windows, with countdowns measured by the database clock. */
final class EditionController
{
    public function __invoke(CurrentEdition $current, Clock $clock): View
    {
        $edition = $current->find();

        return view('edition', ['page' => $edition === null ? null : $current->page($edition, $clock->now())]);
    }
}
