<?php

/*
 * The official contact details and social links, supplied by the owner. They become editable
 * settings in the content management step (F6.1) and these values then move there.
 */
return [
    'contact' => [
        'email' => 'mostbeautifulyorubagirl@gmail.com',
        'phone' => '+234 806 398 3721',
    ],
    // The looping video behind the home page hero. The file is delivered with the other media, not kept in the
    // repository, and the page shows the poster when it is missing.
    'hero' => [
        'video' => 'media/hero.mp4',
        'poster' => 'images/hero-poster.webp',
    ],
    /*
     * The events shown on the home page, each with its own times in Lagos time. `tickets` is only ever `available` or
     * `sold_out`: how many are left is never shown. `placeholder` marks a SAMPLE entry whose date is not confirmed: the
     * page tags it as a sample. Replace these with the organisers' dates and remove the flag; they move to the events
     * table when the content step (F6) is built.
     */
    'events' => [
        [
            'title' => ['en' => 'Grand Finale 2027', 'yo' => 'Ayẹyẹ Ìkẹyìn Ńlá 2027'],
            'starts_at' => '2027-11-18 14:00',
            'tickets' => 'available',
            'placeholder' => true,
        ],
    ],
    'social' => [
        'instagram' => 'https://www.instagram.com/mostbeautifulyorubagirl/',
        'facebook' => 'https://www.facebook.com/officialmbygpageant',
        'x' => 'https://x.com/MBYG_',
    ],
];
