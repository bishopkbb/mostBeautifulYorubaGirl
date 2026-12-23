<?php

namespace App\Http\Controllers;

use App\View\Components\Navbar;
use Illuminate\Contracts\View\View;

/** The ways to reach the pageant, and the enquiry form. */
final class ContactController
{
    public function __invoke(): View
    {
        return view('contact', [
            'email' => config()->string('site.contact.email'),
            'phone' => config()->string('site.contact.phone'),
            'socials' => (new Navbar)->socials(),
        ]);
    }
}
