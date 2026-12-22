<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

/** Serves a page that only needs its view. The view name is fixed in the route, never taken from the visitor. */
final class PageController
{
    /** @param  view-string  $view */
    public function __invoke(string $view): View
    {
        return view($view);
    }
}
