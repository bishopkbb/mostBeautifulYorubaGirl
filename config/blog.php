<?php

/*
 * The articles and the press coverage of the Blog page, newest first on the page whatever the order here. Until the admin panel keeps them (F6) they
 * are written here, and only from facts the owner has given: nothing is invented. `title`, `summary` and `body` (a list of
 * paragraphs) are written per language; a language that is missing falls back to English and the page says so. `image` is a
 * picture of `public/images` that has a `-sm` size, `source` and `video` are optional links (https only).
 */
return [
    // Coverage of the pageant by other publications: the headline as the publisher wrote it, the date it appeared, and a short
    // summary in our own words. Nothing of the article is copied, and the link opens it on the publisher's site.
    'press' => [
        [
            'outlet' => 'The Impact Newspaper',
            'date' => '2025-12-02',
            'headline' => 'Miss Ikorodu Emerges Most Beautiful Yoruba Girl',
            'summary' => 'A report on the fifth edition, held in Ibadan, where the pageant was said to promote cultural heritage and the empowerment of women.',
            'url' => 'https://www.theimpactnewspaper.com/2025/12/02/miss-ikorodu-emerges-most-beautiful-yoruba-girl/',
        ],
        [
            'outlet' => 'New Telegraph',
            'date' => '2022-11-04',
            'headline' => 'I’ve always seen winning, success as challenge to do more – Adeleke',
            'summary' => 'An interview with the founder ahead of the second edition on 13 November 2022, on why she created a pageant that celebrates Yoruba heritage and gives women and rural communities a platform.',
            'url' => 'https://www.newtelegraphng.com/ive-always-seen-winning-success-as-challenge-to-do-more-adeleke/',
        ],
        [
            'outlet' => 'Tribune Online',
            'date' => '2021-06-11',
            'headline' => 'I didn’t start winning until I learnt to embrace failure — Queen Ola, MBYG convener',
            'summary' => 'An interview by Rotimi Ige with the Convener before the first crowning, planned for 4 July 2021 at Jogor event centre, Ibadan: the pageant, initiated by Rosamide Entertainment and endorsed by the Olubadan of Ibadan land, and her own road through modelling and pageants.',
            'url' => 'https://tribuneonlineng.com/i-didnt-start-winning-until-i-learnt-to-embrace-failure-queen-ola-mbyg-convener/',
        ],
    ],

    // Posts on social media about the pageant, each a link to the original, never a copy or an embed. The owner has the consent of
    // the posts shown. `by` is the account that made the post, and `kind` is reel, photo or carousel. Only what can be seen from
    // outside is stated: the date, the kind and who posted it.
    'social' => [
        ['date' => '2026-12-20', 'kind' => 'reel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/reel/DhLc43UCkjo/'],
        ['date' => '2026-12-15', 'kind' => 'reel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/reel/Dg-9JsuRl2J/'],
        ['date' => '2026-12-15', 'kind' => 'reel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/reel/Dg-v3BGRk-5/'],
        ['date' => '2026-12-15', 'kind' => 'reel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/reel/Dg-vYuNxMfL/'],
        ['date' => '2026-12-15', 'kind' => 'reel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/reel/Dg-Gr6ThYSO/'],
        ['date' => '2026-12-15', 'kind' => 'photo', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/p/Dg-wVNDCJMj/'],
        ['date' => '2026-12-15', 'kind' => 'carousel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/p/Dg-GbpuFTem/'],
        ['date' => '2026-12-14', 'kind' => 'carousel', 'by' => 'M B Y G', 'url' => 'https://www.instagram.com/mostbeautifulyorubagirl/p/Dg8FQLzFVsN/'],
        ['date' => '2026-11-18', 'kind' => 'reel', 'by' => 'FluxITV', 'url' => 'https://www.instagram.com/fluxitv/reel/Df6YvxABUtP/'],
        ['date' => '2026-11-17', 'kind' => 'reel', 'by' => 'IBADAN PEOPLE AND LIFESTYLE', 'url' => 'https://www.instagram.com/ibadanslayers/reel/Df2Uxw1oBMv/'],
        ['date' => '2026-11-16', 'kind' => 'reel', 'by' => 'IBADAN PEOPLE AND LIFESTYLE', 'url' => 'https://www.instagram.com/ibadanslayers/reel/DfzwX36MYe5/'],
    ],

    'posts' => [
        [
            'slug' => 'why-queen-mide-adeleke-created-the-pageant',
            'date' => '2022-11-04',
            'image' => 'convener',
            'alt' => ['en' => 'Queen Mide Adeleke, Convener of The Most Beautiful Yoruba Girl, seated in a blue Yoruba outfit'],
            'title' => ['en' => 'Why Queen Mide Adeleke created a pageant for Yoruba heritage'],
            'summary' => ['en' => 'In a 2022 interview, the Convener explained that the pageant exists to celebrate Yoruba culture and to give women and rural communities a platform.'],
            'body' => ['en' => [
                'Queen Mide Adeleke, a former beauty queen and a promoter of art and culture, is the Convener of The Most Beautiful Yoruba Girl.',
                'In an interview with New Telegraph in November 2022, ahead of the second edition on 13 November 2022, she said she created the pageant to promote Yoruba cultural heritage and, at the same time, to give women and people in rural areas a platform for empowerment.',
                'She also spoke of her hope to offer scholarships to young women and to bring potable water to rural communities.',
                'Since then the pageant has grown into a yearly grand finale in Ibadan, open to young women from the Yoruba-speaking states of Nigeria.',
            ]],
            'source' => ['label' => 'New Telegraph', 'url' => 'https://www.newtelegraphng.com/ive-always-seen-winning-success-as-challenge-to-do-more-adeleke/'],
        ],
        [
            'slug' => 'esther-akinwale-crowned-2026',
            'date' => '2026-11-15',
            'image' => 'part-finale',
            'alt' => ['en' => 'The 2026 queen with the first and second runners-up on the night of the finale'],
            'title' => ['en' => 'Esther Akinwale of Lagos is crowned Most Beautiful Yoruba Girl 2026'],
            'summary' => ['en' => 'Miss Eko took the crown at the sixth grand finale in Ibadan, with Miss Ekiti and Miss Oyo as the first and second runners-up.'],
            'body' => ['en' => [
                'The sixth edition of The Most Beautiful Yoruba Girl came to its grand finale on 15 November 2026 at De Signature Tower, Jericho, Ibadan.',
                'Esther Oluwagbemileke Akinwale, who represented Lagos as Miss Eko, was crowned Most Beautiful Yoruba Girl 2026.',
                'Oluwatoyin Ilerioluwa Ayoola, Miss Ekiti, was the first runner-up, and Abiodun Ariyike Oyekunle, Miss Oyo, was the second runner-up.',
                'Every contestant of the pageant is a young woman from the Yoruba-speaking states of Nigeria, and the night celebrated Yoruba culture, grace and heritage.',
            ]],
            'video' => 'https://www.facebook.com/watch/?v=1147864077727230',
        ],
        [
            'slug' => 'aramide-dasilva-crowned-2025',
            'date' => '2025-12-02',
            'image' => 'archive-2025',
            'alt' => ['en' => 'The 2025 queen on stage on the night of the finale'],
            'title' => ['en' => 'Aramide DaSilva of Lagos is crowned Most Beautiful Yoruba Girl 2025'],
            'summary' => ['en' => 'The fifth edition of the pageant ended in Ibadan with Miss Eko as queen and Miss Oyo as first runner-up.'],
            'body' => ['en' => [
                'The fifth edition of The Most Beautiful Yoruba Girl ended in Ibadan, the capital of Oyo State, with the crowning of Aramide DaSilva, who represented Lagos as Miss Eko.',
                'Ololade Eniola Oduola, Miss Oyo, was the first runner-up and Itunu Temilade Owoyomi was the second runner-up.',
                'The other titles of the night went to Glory Johnson (Miss Culture), Omonike Ajasin (Miss Tourism), Elufunke Awogoke (Top Model) and Itunu Aremu (5th Princess).',
                'The pageant promotes cultural heritage and the empowerment of women.',
            ]],
            'source' => ['label' => 'The Impact Newspaper', 'url' => 'https://www.theimpactnewspaper.com/2025/12/02/miss-ikorodu-emerges-most-beautiful-yoruba-girl/'],
        ],
    ],
];
