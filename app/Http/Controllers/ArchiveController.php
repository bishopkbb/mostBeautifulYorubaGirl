<?php

namespace App\Http\Controllers;

use App\Archive\PastEditions;
use Illuminate\Contracts\View\View;

/** The past editions, newest first. */
final class ArchiveController
{
    public function __invoke(PastEditions $editions): View
    {
        return view('archive', ['editions' => $editions->all(), 'pending' => $editions->pending()]);
    }
}
