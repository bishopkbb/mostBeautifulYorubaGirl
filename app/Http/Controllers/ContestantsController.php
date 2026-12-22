<?php

namespace App\Http\Controllers;

use App\Contestants\Roster;
use Illuminate\Contracts\View\View;

/** All the contestants, with a way to choose a state. */
final class ContestantsController
{
    public function __invoke(Roster $roster): View
    {
        return view('contestants', ['contestants' => $roster->sorted(), 'states' => $roster->states()]);
    }
}
