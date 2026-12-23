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
    /*
     * The row of photographs and videos on the home page, a taste of the Gallery page. A photograph has a `file` (the name
     * without extension in `public/images/gallery`, a 640 wide and a 320 wide copy ending in `-sm`), its `year` and a
     * description in both languages. An entry with a `url` is a video: it shows a still and opens the address in a new tab.
     */
    'gallery' => [
        ['file' => 'g1', 'year' => 2026, 'alt' => ['en' => 'The crowned queen smiling on stage, a hand raised to her crown', 'yo' => 'Ayaba tí a dé ládé tí ó ń rẹ́rìn-ín lórí ìpele, tí ó gbé ọwọ́ sókè sí adé rẹ̀']],
        ['file' => 'video-results', 'url' => 'https://www.facebook.com/watch/?v=1147864077727230', 'label' => 'results', 'alt' => ['en' => 'The 2026 queen and her two runners-up on the night of the finale: watch the results', 'yo' => 'Ayaba 2026 àti àwọn méjì tó tẹ̀lé e ní òru ayẹyẹ ìkẹyìn: wo àbájáde rẹ̀']],
        ['file' => 'g2', 'year' => 2025, 'alt' => ['en' => 'The 2025 queen seated in her crown, sash and beaded necklace, holding a sceptre', 'yo' => 'Ayaba 2025 tí ó jókòó nínú adé, ọ̀já àti ìlẹ̀kẹ̀ rẹ̀, tí ó di ọ̀pá àṣẹ mú']],
        ['file' => 'g3', 'year' => 2026, 'alt' => ['en' => 'A contestant in a white veil with a microphone, her sash reading Miss Osun', 'yo' => 'Olùdíje kan nínú ìbòjú funfun pẹ̀lú gbohùngbohùn, ọ̀já rẹ̀ kà Miss Osun']],
        ['file' => 'video', 'url' => 'https://www.instagram.com/reel/Dg-xBTlCjwe/', 'alt' => ['en' => 'Highlights of the grand finale: the queen crowned with every contestant beside her', 'yo' => 'Àkópọ̀ ayẹyẹ ìkẹyìn ńlá: ayaba tí a dé ládé pẹ̀lú gbogbo àwọn olùdíje lẹ́gbẹ̀ẹ́ rẹ̀']],
        ['file' => 'g4', 'year' => 2025, 'alt' => ['en' => 'A performer raising a flaming torch in a traditional ceremony on stage', 'yo' => 'Òṣèré kan tí ó gbé ògùṣọ̀ iná sókè nínú ayẹyẹ àṣà lórí ìpele']],
        ['file' => 'g5', 'year' => 2026, 'alt' => ['en' => 'A performer kneeling in a spotlight, pointing into the crowd', 'yo' => 'Òṣèré kan tí ó kúnlẹ̀ nínú ìmọ́lẹ̀, tí ó ń tọ́ka sí àwùjọ']],
        ['file' => 'g6', 'year' => 2025, 'alt' => ['en' => 'A contestant in a wide patterned headdress and a matching dress', 'yo' => 'Olùdíje kan nínú ọ̀ṣọ́ orí gbígbòòrò àti aṣọ tó bá a mu']],
        ['file' => 'g7', 'year' => 2026, 'alt' => ['en' => 'A contestant in a bright print dress with a Miss Tourism sash', 'yo' => 'Olùdíje kan nínú aṣọ aláwọ̀ mèremère pẹ̀lú ọ̀já Miss Tourism']],
        ['file' => 'g8', 'year' => 2025, 'alt' => ['en' => 'A performer in white robes standing behind a contestant in a Miss sash', 'yo' => 'Òṣèré kan nínú aṣọ funfun tí ó dúró lẹ́yìn olùdíje kan tí ó wọ ọ̀já Miss']],
    ],
    /*
     * The past editions on the Past Editions page, newest first. `image` is a picture in `public/images` (a 1000 and a 500
     * wide copy ending in `-sm`), `strip` names four photographs of the gallery list above, `finale` the date and the place of
     * the finale when they are known, `video` an https address of a video of the result, and `placings` the queen and the
     * runners-up. The placings are shown only when `consent` is exactly true, which stands for the contract each of them
     * signed, in which being named is agreed (owner, 22 December 2026, and D-43); a name without it is never shown. Each place
     * is `['name' => '...', 'title' => 'Miss ...']` (the title may be empty), `others` lists the other titles of the finale in the same form, and a place that is not known is simply left out. Editions one to four are not here yet: the organisers have to supply them with the photograph rights (D-28).
     * `archive_pending` lists the edition numbers that show as a placeholder card until then. Move a number out of it, and its
     * entry into `archive`, when its album arrives.
     */
    'archive_pending' => [1, 2, 3, 4],
    // The year of each edition that has a placeholder card, from the pageant's own posts: it began in 2021, and the fifth edition was 2025.
    'archive_years' => [1 => 2021, 2 => 2022, 3 => 2023, 4 => 2024],
    'archive' => [
        [
            'year' => 2026,
            'edition' => 6,
            'image' => 'part-finale',
            'alt' => ['en' => 'The 2026 queen with the first and second runners-up on the night of the finale', 'yo' => 'Ayaba 2026 pẹ̀lú àwọn tó tẹ̀lé e àkọ́kọ́ àti ìkejì ní òru ayẹyẹ ìkẹyìn'],
            'strip' => ['g1', 'g3', 'g5', 'g7'],
            'finale' => ['date' => '2026-11-15', 'venue' => 'De Signature Tower, Jericho, Ibadan'],
            'video' => 'https://www.facebook.com/watch/?v=1147864077727230',
            'placings' => [
                'consent' => true,
                'queen' => ['name' => 'Esther Oluwagbemileke Akinwale', 'title' => 'Miss Eko'],
                'first' => ['name' => 'Oluwatoyin Ilerioluwa Ayoola', 'title' => 'Miss Ekiti'],
                'second' => ['name' => 'Abiodun Ariyike Oyekunle', 'title' => 'Miss Oyo'],
            ],
        ],
        [
            'year' => 2025,
            'edition' => 5,
            'image' => 'archive-2025',
            'alt' => ['en' => 'The 2025 queen, seated with her crown and sceptre, between the first and second runners-up', 'yo' => 'Ayaba 2025, tí ó jókòó pẹ̀lú adé àti ọ̀pá àṣẹ rẹ̀, láàárín àwọn tó tẹ̀lé e àkọ́kọ́ àti ìkejì'],
            'strip' => ['g2', 'g4', 'g6', 'g8'],
            'finale' => ['date' => '2025-11-30', 'venue' => 'Jogor Centre, Ibadan'],
            'video' => null,
            'placings' => [
                'consent' => true,
                'queen' => ['name' => 'Aramide DaSilva', 'title' => 'Miss Eko'],
                'first' => ['name' => 'Ololade Eniola Oduola', 'title' => 'Miss Oyo'],
                'second' => ['name' => 'Itunu Temilade Owoyomi', 'title' => ''],
                'others' => [
                    ['name' => 'Glory Johnson', 'title' => 'Miss Culture'],
                    ['name' => 'Omonike Ajasin', 'title' => 'Miss Tourism'],
                    ['name' => 'Elufunke Awogoke', 'title' => 'Top Model'],
                    ['name' => 'Itunu Aremu', 'title' => '5th Princess'],
                ],
            ],
        ],
    ],
    /*
     * The contestants on the Contestants page, and the first four on the home page. Each has her running number in the order
     * of approval (the number people read is made from it by `App\Contestants\EntryNumber`: MBYG, the year below and the
     * running number, for example MBYG-2027-001, D-79), the state (`lag`, `oyo`, `osu`, `eki` or `kwa`) and a picture in
     * `public/images` (a 600 and a 300 wide copy ending in `-sm`). `sample` marks a placeholder: these are real contestants of
     * the 2026 finale with INVENTED numbers and no names, shown until registration for the current edition has closed and its
     * profiles are approved with the contestants' consent (D-27). The real list comes from the entries table (F6), with the
     * year of each contestant's own edition.
     */
    'contestants_year' => 2027,
    'contestants' => [
        ['sequence' => 1, 'state' => 'lag', 'image' => 'contestant-lag', 'sample' => true],
        ['sequence' => 2, 'state' => 'oyo', 'image' => 'contestant-oyo', 'sample' => true],
        ['sequence' => 3, 'state' => 'osu', 'image' => 'contestant-osu', 'sample' => true],
        ['sequence' => 4, 'state' => 'eki', 'image' => 'contestant-eki', 'sample' => true],
        ['sequence' => 5, 'state' => 'kwa', 'image' => 'contestant-kwa', 'sample' => true],
    ],
    'social' => [
        'instagram' => 'https://www.instagram.com/mostbeautifulyorubagirl/',
        'facebook' => 'https://www.facebook.com/officialmbygpageant',
        'x' => 'https://x.com/MBYG_',
    ],
];
