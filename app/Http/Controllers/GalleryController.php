<?php

namespace App\Http\Controllers;

use App\Gallery\Library;
use Illuminate\Contracts\View\View;

/** The photographs of the finales, with a viewer, and the videos. */
final class GalleryController
{
    public function __invoke(Library $library): View
    {
        return view('gallery', ['photos' => $library->photos(), 'editions' => $library->editions(), 'videos' => $library->videos()]);
    }
}
