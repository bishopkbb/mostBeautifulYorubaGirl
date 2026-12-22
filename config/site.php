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
    /*
     * The quotes of the testimonials carousel, each with the role of the speaker and never a name. `placeholder` marks a
     * SAMPLE written by us, not the words of a real person: the page tags it as a sample. Replace each with a quote the
     * speaker has approved in writing and remove the flag. They move to the content tables in F6.
     */
    'testimonials' => [
        [
            'quote' => [
                'en' => 'Standing on that stage in my own language and my own dress, I felt, for the first time, that my culture was being celebrated and not only remembered.',
                'yo' => 'Bí mo ṣe dúró lórí ìpele yẹn ní èdè mi àti nínú aṣọ mi, mo nímọ̀lára, fún ìgbà àkọ́kọ́, pé à ń ṣe àjọyọ̀ àṣà mi, kì í ṣe pé a kàn ń rántí rẹ̀ nìkan.',
            ],
            'role' => ['en' => 'Past contestant', 'yo' => 'Olùdíje tẹ́lẹ̀'],
            'placeholder' => true,
        ],
        [
            'quote' => [
                'en' => 'A night that put Yoruba culture where it belongs: in the spotlight and in the hands of young women.',
                'yo' => 'Òru kan tí ó fi àṣà Yorùbá sí ibi tí ó yẹ kí ó wà: nínú ìmọ́lẹ̀ àti ní ọwọ́ àwọn ọ̀dọ́bìnrin.',
            ],
            'role' => ['en' => 'Guest and partner', 'yo' => 'Àlejò àti alábàáṣiṣẹ́pọ̀'],
            'placeholder' => true,
        ],
        [
            'quote' => [
                'en' => 'I watched my daughter grow in confidence within a few weeks. She came home proud of who she is.',
                'yo' => 'Mo rí bí ọmọbìnrin mi ṣe dàgbà ní ìgboyà láàárín ọ̀sẹ̀ díẹ̀. Ó padà wálé pẹ̀lú ìgbéraga fún ẹni tí ó jẹ́.',
            ],
            'role' => ['en' => 'Parent of a contestant', 'yo' => 'Òbí olùdíje'],
            'placeholder' => true,
        ],
    ],
    /*
     * The sponsors and partners in the strip on the home page. A real entry is `['name' => 'Name', 'logo' => 'images/sponsors/name.webp', 'url' => 'https://...', 'placeholder' => false]`,
     * with the logo file in `public/images/sponsors` and the written permission of the sponsor to show it. The eight
     * `placeholder` entries stand in until then and show as empty "Sponsor logo" slots, never as a made-up brand.
     */
    'sponsors' => [
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
        ['name' => null, 'logo' => null, 'url' => null, 'placeholder' => true],
    ],
    'social' => [
        'instagram' => 'https://www.instagram.com/mostbeautifulyorubagirl/',
        'facebook' => 'https://www.facebook.com/officialmbygpageant',
        'x' => 'https://x.com/MBYG_',
    ],
];
