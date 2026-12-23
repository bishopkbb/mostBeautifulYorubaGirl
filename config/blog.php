<?php

/*
 * The articles and the press coverage of the Blog page, newest first on the page whatever the order here. Until the admin panel keeps them (F6) they
 * are written here, and only from facts the owner has given: nothing is invented. `title`, `summary` and `body` (a list of
 * paragraphs) are written per language; `photos` is an optional list of pictures of `public/images/blog` shown under the article, each with its `name`, its pixel `size` and a description `alt` per language; a language that is missing falls back to English and the page says so. `image` is a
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
        ['date' => '2026-12-15', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Thanks to everyone behind the 2026 finale, one month on', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02jmHiiUGZW2MzW3aCmCfFcYaKZ9Tr3GnNayivLS9dhBnmk6zeuoermSRugDSUdrm4l'],
        ['date' => '2026-12-14', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Farewell to the fifth queen', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid029Pf8BXweGtgwh7ff7M7vfLe32qrzv6iB9BmEqMcm74wXfwS3iuzf5ixCQxsRtA7Cl'],
        ['date' => '2026-12-14', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Finale photographs', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid0GgQpVHRPRcZJCVVGjtviVhq2BuemaFfPAwvaPsvRJwC3QNk3XWt3qJ1eriQCDMZpl'],
        ['date' => '2026-11-19', 'kind' => 'reel', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'A pampering session before the finale', 'url' => 'https://www.facebook.com/reel/4576899469292153/'],
        ['date' => '2026-11-15', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Finale day', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid0RMYR4yV6RQ3uSpTfCQarYZK6ed39aNCAb9aJ1MJ24i9XXa4VgbHtTXFET42GMx5Kl'],
        ['date' => '2026-11-12', 'kind' => 'reel', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'CPR training at camp', 'url' => 'https://www.facebook.com/reel/2803571333392983/'],
        ['date' => '2026-11-12', 'kind' => 'reel', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Morning devotion at camp', 'url' => 'https://www.facebook.com/reel/1930118798348652/'],
        ['date' => '2026-11-10', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Camp session on cultural ambassadors', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02q9QoLTfLwS7wFHSWkU2n7GdFdGerBZwJhtVywMhvZhcLy2o8tnvVkERmE8SRdbbMl'],
        ['date' => '2026-11-09', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Many Seeds, One Forest', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02PUmWKtsQLLNrJ8r4DnRrv5fbTwA4U3uZY2tyc9TJ2s2sJDS4n5ErMvXaxc3A8aGVl'],
        ['date' => '2026-11-03', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Finale tickets', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02btF8F54eRzdqbNtcYLRL3TZVXDQHcwogQFiQmV5hUSWQAjXRm4AsqRg6PvwKAaqHl'],
        ['date' => '2026-10-15', 'kind' => 'reel', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'No bikini round', 'url' => 'https://www.facebook.com/reel/989394710872505/'],
        ['date' => '2026-07-05', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Launch of the Afro-Arts Gala', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid0U7KMYiJUTypPs1Tp93gcesgzSCxjSf9XJKpunxgjNDD3MwwEMmquSi26wi6UBWFEl'],
        ['date' => '2026-04-27', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Entries open for 2026', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02Sf7cVzryRPBeiAYn2giMF6CcsNmJkHfwFCQUSX1rvkkkX1ic6W3Cw5hc1BrSnhpSl'],
        ['date' => '2025-12-22', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'MBYG at 5', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid022AQBbVWrGFD1U3KLZq4pWz8WjUh5hch2WeK9APUaoH6FBmjNtNz8ujTvP8P6HZCkl'],
        ['date' => '2024-07-04', 'kind' => 'post', 'by' => 'Most Beautiful Yoruba Girl Pageant', 'label' => 'Three years of MBYG', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid0YAEAXR6bYqzTtXWXxpzqkCmcitf4LhYHvHXtAgu69pRhkJGcJWJBa81nBPMnsRRyl'],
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
            'slug' => 'the-pageant-in-dates',
            'date' => '2026-12-23',
            'image' => 'blog/the-pageant-in-dates',
            'alt' => ['en' => ''],
            'title' => ['en' => 'The Most Beautiful Yoruba Girl in dates'],
            'summary' => ['en' => 'From the first crowning in 2021 to the sixth finale in 2026: the story of the pageant as its own posts tell it.'],
            'body' => ['en' => [
                'The Most Beautiful Yoruba Girl began in 2021. In June 2021 its convener announced the first crowning for 4 July 2021 at Jogor event centre in Ibadan, with the endorsement of the Olubadan of Ibadan land. On 4 July 2024 the pageant marked three years and thanked its sponsors, partners, queens and committee.',
                'In April 2022 the planning committee paid a courtesy visit to Goldmender Investment Ltd about the 2021 edition and the plans for 2022, and the 2021 ambassador queen, Haleemah Owolabi, joined an outreach to Makoko. The second edition was set for 13 November 2022.',
                'The third finale followed in December 2023, and the pageant shared photographs of its finalists in their introduction wear and in Adire. The fourth edition went to camp in December 2024, and its queen is Queen Adesewa.',
                'The fifth edition opened with a ceremony on 25 September 2025 at Tunde Odunlade Arts and Culture Connexions in Bodija, Ibadan, and its main event, planned for 30 November 2025, was held at Jogor Centre in Ibadan. Aramide DaSilva was crowned, and the pageant celebrated five years with a MBYG at 5 set of photographs on 22 December 2025.',
                'The sixth edition, The Ceremonial Experience, ended on Sunday 15 November 2026 at De-Signature Tower in Jericho, Ibadan, where Esther Oluwagbemileke Akinwale of Lagos was crowned.',
            ]],
            'source' => ['label' => 'Official MBYG Facebook page', 'url' => 'https://www.facebook.com/officialmbygpageant'],
        ],
        [
            'slug' => 'inside-the-ceremonial-experience-2026',
            'date' => '2026-11-15',
            'image' => 'blog/inside-the-ceremonial-experience-2026',
            'alt' => ['en' => ''],
            'title' => ['en' => 'Inside The Ceremonial Experience, the sixth finale'],
            'summary' => ['en' => 'The theme, the programme, the judge, the vendors and the performers of the grand finale on 15 November 2026.'],
            'body' => ['en' => [
                'The sixth edition of The Most Beautiful Yoruba Girl was called The Ceremonial Experience. Its grand finale took place on Sunday 15 November 2026 at De-Signature Tower, Jericho, Ibadan, with an Adire carpet at 12 noon and the main event at 2 pm.',
                'Queen Temiloluwa Idowu Daramola was named as one of the judges of the night.',
                'In October the pageant called for vendors for the day, for food, drinks, fashion, beauty, crafts, books, decor and souvenirs, with one vendor for each category. The organisers also called for cultural performers: chanters, drummers, percussionists, dancers, poets and storytellers.',
                'A promotional reel made a joke of one fact about the pageant: it has no bikini round. The contestants came from the Yoruba-speaking states, among them Lagos, Oyo, Ekiti, Ondo, Osun and Kwara.',
            ]],
            'source' => ['label' => 'Official MBYG Facebook page', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02btF8F54eRzdqbNtcYLRL3TZVXDQHcwogQFiQmV5hUSWQAjXRm4AsqRg6PvwKAaqHl'],
            'video' => 'https://www.facebook.com/watch/?v=1147864077727230',
        ],
        [
            'slug' => 'inside-the-2026-camp',
            'date' => '2026-11-12',
            'image' => 'blog/inside-the-2026-camp',
            'alt' => ['en' => ''],
            'title' => ['en' => 'Before the crown: inside the 2026 camp'],
            'summary' => ['en' => 'Culture, first aid, health and a little fun: how the contestants of the sixth edition spent their camp.'],
            'body' => ['en' => [
                'Before the finale, the contestants of the sixth edition spent days in camp with the state representatives, six in all, in sashes for Eko, Oyo, Ekiti, Ondo, Kwara and Osun. The pageant shared reels of their training, of the morning devotion and of a playful election to choose a camp leader.',
                'One session, led by Adigun Oro, was about promoting Yoruba heritage as cultural ambassadors. Another, with Noosi Tiwantiwa and nurse Dejoke Ogunbiyi, covered personal hygiene and healthy living.',
                'The Oyo State branch of the Nigerian Red Cross taught the contestants CPR.',
                'Each finalist also made a short video about something distinctive in her state, for the Miss Influential award, which goes to the video with the highest combined engagement. Hours before the finale the contestants took a pampering session at Lush and Bloom.',
            ]],
            'photos' => [
                ['name' => 'camp/camp-1', 'size' => [900, 1200], 'alt' => ['en' => 'A contestant in a yellow patterned outfit and an MBYG Miss sash has her sash adjusted while two other contestants sit nearby with papers']],
                ['name' => 'camp/camp-2', 'size' => [900, 1200], 'alt' => ['en' => 'A contestant in a green and purple dress and a Miss Osun sash stands in front of an Afro Arts Festival banner']],
                ['name' => 'camp/camp-3', 'size' => [900, 1200], 'alt' => ['en' => 'Six contestants in a row, their sashes reading Eko, Oyo, Ekiti, Ondo, Kwara and Osun']],
                ['name' => 'camp/camp-4', 'size' => [900, 1200], 'alt' => ['en' => 'The contestants of the six states posing together in front of a Most Beautiful Yoruba Girl banner']],
            ],
            'source' => ['label' => 'Official MBYG Facebook page', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02q9QoLTfLwS7wFHSWkU2n7GdFdGerBZwJhtVywMhvZhcLy2o8tnvVkERmE8SRdbbMl'],
        ],
        [
            'slug' => 'beyond-the-crown-the-queens-projects',
            'date' => '2026-06-26',
            'image' => 'blog/beyond-the-crown-the-queens-projects',
            'alt' => ['en' => ''],
            'title' => ['en' => 'Beyond the crown: the queens’ projects'],
            'summary' => ['en' => 'Each queen carries a project of her own into her reign. Some of them, in the pageant’s own words.'],
            'body' => ['en' => [
                'A queen of The Most Beautiful Yoruba Girl does more than wear the crown: she takes on a pet project. On 26 June 2025 the pageant congratulated Queen Temiloluwa Benita Idowu on completing hers, and thanked the speaker and the school that welcomed it. In 2022 the 2021 ambassador queen had taken part in an outreach to Makoko.',
                'In June 2026 the pageant announced the projects of its two latest queens. Aramide DaSilva, the 2025 winner, was preparing hers.',
                'Queen Itunu Owoyomi, the 2025 second runner-up, held hers on 26 June 2026 in Abia State, while she was serving in the NYSC. It was called Many Seeds, One Forest, and its themes were unity, positivity and the empowerment of young people. The pageant said she was the first of its queens in five years to take a project beyond the South-West.',
                'On 14 December 2026 the pageant thanked Aramide DaSilva for her service as her reign came to a close.',
            ]],
            'source' => ['label' => 'Official MBYG Facebook page', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02PUmWKtsQLLNrJ8r4DnRrv5fbTwA4U3uZY2tyc9TJ2s2sJDS4n5ErMvXaxc3A8aGVl'],
        ],
        [
            'slug' => 'afro-arts-gala-first-edition',
            'date' => '2026-09-12',
            'image' => 'blog/afro-arts-gala-first-edition',
            'alt' => ['en' => ''],
            'title' => ['en' => 'Afro-Arts Gala 1.0 brings creatives together in Ibadan'],
            'summary' => ['en' => 'A new event linked to the pageant, for African creatives, arts, fashion and culture, held on 11 and 12 September 2026.'],
            'body' => ['en' => [
                'In July 2026 the pageant introduced the Afro-Arts Gala, a new event linked to it, for African creatives, arts, fashion and culture, with runway shows, exhibits and live entertainment.',
                'It was held at The Jagz in Ibadan. On Friday 11 September 2026 there was a creatives symposium, free to attend. On Saturday 12 September came the ticketed gala, with a runway, a parade of relics and games.',
                'It was first announced in April as a two-day plan, a leaders’ brunch followed by the gala, for August 2026. After the weekend the pageant shared a recap that credited the fashion brands that showed their work.',
            ]],
            'source' => ['label' => 'Official MBYG Facebook page', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid0RaeX1J43q1XS8m42u9Xvk4gCCndNiDYvy9yfRvkKGANe25bdWTcMRMZGYqehd4itl'],
        ],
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
