<?php

use function Pest\Laravel\get;

it('lists the articles newest first, the latest one marked, each with its date, summary and a way in', function () {
    $html = (string) get('/en/blog')->assertOk()->getContent();

    expect(strpos($html, 'Esther Akinwale of Lagos'))->toBeLessThan((int) strpos($html, 'Aramide DaSilva of Lagos'));
    expect(substr_count($html, '<article'))->toBe(8);
    expect(substr_count($html, 'Latest'))->toBe(1);
    expect($html)->toContain('<time datetime="2026-11-15">15 November 2026</time>');
    expect($html)->toContain('href="'.url('/en/blog/esther-akinwale-crowned-2026').'"');
    expect(file_exists(public_path('images/part-finale-sm.webp')))->toBeTrue();
});

it('shows an article with its paragraphs, its video and the other article', function () {
    $html = (string) get('/en/blog/esther-akinwale-crowned-2026')->assertOk()->getContent();

    expect($html)->toContain('De Signature Tower, Jericho, Ibadan')->toContain('Miss Ekiti')->toContain('Miss Oyo');
    expect($html)->toContain('href="https://www.facebook.com/watch/?v=1147864077727230" target="_blank" rel="noopener"');
    expect($html)->toContain('More from the blog')->toContain('href="'.url('/en/blog/the-pageant-in-dates').'"');
    $more = explode('</section>', explode('aria-labelledby="more-title"', $html)[1])[0];
    expect($more)->not->toContain('esther-akinwale-crowned-2026');
});

it('credits the source of the 2025 article', function () {
    $html = (string) get('/en/blog/aramide-dasilva-crowned-2025')->getContent();

    expect($html)->toContain('Source:')->toContain('The Impact Newspaper');
    expect($html)->toContain('<title>Aramide DaSilva of Lagos is crowned Most Beautiful Yoruba Girl 2025 | Blog');
});

it('answers 404 for an article that does not exist or an address that is not a slug', function () {
    get('/en/blog/no-such-article')->assertNotFound();
    get('/en/blog/Bad_Slug')->assertNotFound();
    get('/en/blog/..%2Fetc')->assertNotFound();
});

it('says in Yoruba, on the page and in the language of the text, that an article is in English only', function () {
    $html = (string) get('/yo/blog/esther-akinwale-crowned-2026')->assertOk()->getContent();

    expect($html)->toContain('Àpilẹ̀kọ yìí wà ní èdè Gẹ̀ẹ́sì nìkan.');
    expect($html)->toMatch('/<article\s+lang="en"\s*>/');
    expect($html)->toMatch('/<p lang="yo" class="[^"]*">Àpilẹ̀kọ yìí/');
    expect((string) get('/yo/blog')->getContent())->toContain('Ka àpilẹ̀kọ náà')->toContain('lang="en"');
});

it('uses the text of the language of the page when an article has one', function () {
    config(['blog.posts.6.title.yo' => 'Ayaba tuntun', 'blog.posts.6.summary.yo' => 'Àkótán', 'blog.posts.6.body.yo' => ['Ìpínrọ̀ kan.']]);

    $html = (string) get('/yo/blog/esther-akinwale-crowned-2026')->getContent();

    expect($html)->toContain('Ayaba tuntun');
    expect($html)->toContain('Ìpínrọ̀ kan.');
    expect($html)->not->toContain('Àpilẹ̀kọ yìí wà ní èdè Gẹ̀ẹ́sì nìkan.');
});

it('lists the press coverage as links to the publishers, newest first, in a new tab', function () {
    $html = (string) get('/en/blog')->getContent();

    expect($html)->toContain('In the press');
    expect(strpos($html, 'The Impact Newspaper'))->toBeLessThan((int) strpos($html, 'New Telegraph'));
    expect($html)->toContain('href="https://www.theimpactnewspaper.com/2025/12/02/miss-ikorodu-emerges-most-beautiful-yoruba-girl/" target="_blank" rel="noopener"');
    expect($html)->toContain('href="https://www.newtelegraphng.com/ive-always-seen-winning-success-as-challenge-to-do-more-adeleke/"');
    expect($html)->toContain('<time datetime="2022-11-04">4 November 2022</time>');
    expect($html)->toContain('<time datetime="2021-06-11">11 June 2021</time>')->toContain('href="https://tribuneonlineng.com/i-didnt-start-winning-until-i-learnt-to-embrace-failure-queen-ola-mbyg-convener/"');
    expect(strpos($html, 'New Telegraph'))->toBeLessThan((int) strpos($html, 'Tribune Online'));
    $press = explode('</section>', explode('aria-labelledby="press-title"', $html)[1])[0];
    expect(substr_count($press, 'opens in a new tab'))->toBe(3);
    expect($html)->not->toMatch('/\bCEO\b/');
});

it('leaves out press with an address that is not secure, and an incomplete article', function () {
    config(['blog.press.0.url' => 'http://insecure.example', 'blog.posts' => [['slug' => 'x'], ['slug' => 'Bad Slug', 'date' => '2026-01-01', 'image' => 'part-finale', 'title' => ['en' => 'T'], 'summary' => ['en' => 'S'], 'body' => ['en' => ['B']]]]]);

    $html = (string) get('/en/blog')->assertOk()->getContent();

    expect($html)->not->toContain('insecure.example');
    expect($html)->toContain('The first articles are coming soon');
});

it('says the first articles are coming when there are none and no press either', function () {
    config(['blog.posts' => [], 'blog.press' => []]);

    $html = (string) get('/en/blog')->assertOk()->getContent();

    expect($html)->toContain('The first articles are coming soon')->toContain('href="'.url('/en/archive').'"');
    expect($html)->not->toContain('In the press');
});

it('shows the social media posts as cards that link to the original, crediting who posted and when, newest first', function () {
    $html = (string) get('/en/blog')->assertOk()->getContent();
    $social = explode('</section>', explode('aria-labelledby="social-title"', $html)[1])[0];

    expect(substr_count($social, 'href="https://www.instagram.com/'))->toBe(11);
    expect(substr_count($social, 'href="https://www.facebook.com/'))->toBe(15);
    expect(substr_count($social, 'target="_blank" rel="noopener"'))->toBe(26);
    expect($social)->toContain('href="https://www.instagram.com/mostbeautifulyorubagirl/reel/DhLc43UCkjo/"');
    expect($social)->toContain('FluxITV')->toContain('@fluxitv')->toContain('IBADAN PEOPLE AND LIFESTYLE');
    expect($social)->toContain('<time datetime="2026-12-20">20 December 2026</time>');
    expect(strpos($social, '2026-12-20'))->toBeLessThan((int) strpos($social, '2026-11-16'));
    expect($social)->toContain('Photo carousel')->toContain('View on Instagram');
    expect($html)->not->toContain('instagram.com/embed.js');
});

it('accepts only Instagram addresses of a post or a reel and leaves out anything else', function () {
    config(['blog.social' => [
        ['date' => '2026-12-01', 'kind' => 'reel', 'by' => 'Ok', 'url' => 'https://www.instagram.com/ok_account/reel/AbC-1_x/'],
        ['date' => '2026-12-02', 'kind' => 'reel', 'by' => 'Plain', 'url' => 'http://www.instagram.com/a/reel/x/'],
        ['date' => '2026-12-03', 'kind' => 'reel', 'by' => 'Other site', 'url' => 'https://evil.example/a/reel/x/'],
        ['date' => '2026-12-04', 'kind' => 'reel', 'by' => 'Tricky', 'url' => 'https://www.instagram.com.evil.example/a/reel/x/'],
        ['date' => '2026-12-05', 'kind' => 'story', 'by' => 'Kind', 'url' => 'https://www.instagram.com/a/reel/x/'],
    ]]);

    $html = (string) get('/en/blog')->getContent();
    $social = explode('</section>', explode('aria-labelledby="social-title"', $html)[1])[0];

    expect(substr_count($social, 'href="'))->toBe(1);
    expect($social)->toContain('@ok_account');
});

it('has no social section when there is nothing to show, and an article that explains why the pageant exists', function () {
    config(['blog.social' => []]);

    expect((string) get('/en/blog')->getContent())->not->toContain('id="social-title"');
    $post = (string) get('/en/blog/why-queen-mide-adeleke-created-the-pageant')->assertOk()->getContent();
    expect($post)->toContain('13 November 2022')->toContain('New Telegraph');
    expect($post)->not->toMatch('/CEO/');
});

it('shows the posts of the official Facebook page with a short label, who posted and when, in the language of the page', function () {
    $html = (string) get('/en/blog')->getContent();
    $social = explode('</section>', explode('aria-labelledby="social-title"', $html)[1])[0];

    expect($social)->toContain('Many Seeds, One Forest')->toContain('CPR training at camp')->toContain('Finale tickets');
    expect($social)->toContain('Most Beautiful Yoruba Girl Pageant · <time datetime="2026-11-15">15 November 2026</time>');
    expect($social)->toContain('View on Facebook')->toContain('View on Instagram');
    expect($social)->toContain('href="https://www.facebook.com/reel/2803571333392983/"');

    $yoruba = explode('</section>', explode('aria-labelledby="social-title"', (string) get('/yo/blog')->getContent())[1])[0];
    expect($yoruba)->toContain('Wo lórí Facebook');
    expect($yoruba)->toMatch('/<span\s+lang="en"/');
});

it('accepts only the reels and the posts of the pageant page on Facebook', function () {
    config(['blog.social' => [
        ['date' => '2026-12-01', 'kind' => 'reel', 'by' => 'Ok', 'label' => 'Fine', 'url' => 'https://www.facebook.com/reel/1234567890/'],
        ['date' => '2026-12-02', 'kind' => 'post', 'by' => 'Ok', 'label' => 'Fine post', 'url' => 'https://www.facebook.com/officialmbygpageant/posts/pfbid02AbC'],
        ['date' => '2026-12-03', 'kind' => 'post', 'by' => 'Else', 'label' => 'Someone else', 'url' => 'https://www.facebook.com/somebody/posts/pfbid02AbC'],
        ['date' => '2026-12-04', 'kind' => 'reel', 'by' => 'Tricky', 'label' => 'Tricky', 'url' => 'https://www.facebook.com.evil.example/reel/123/'],
        ['date' => '2026-12-05', 'kind' => 'reel', 'by' => 'Plain', 'label' => 'Plain', 'url' => 'http://www.facebook.com/reel/123/'],
    ]]);

    $social = explode('</section>', explode('aria-labelledby="social-title"', (string) get('/en/blog')->getContent())[1])[0];

    expect(substr_count($social, 'href="'))->toBe(2);
    expect($social)->toContain('Fine post');
    expect($social)->not->toContain('Someone else');
    expect($social)->not->toContain('evil.example');
});

it('tells the story of the pageant in dates, only from what the pageant has said', function () {
    $html = (string) get('/en/blog/the-pageant-in-dates')->assertOk()->getContent();

    foreach (['began in 2021', '13 November 2022', 'December 2023', 'December 2024', '25 September 2025', 'planned for 30 November 2025', '15 November 2026'] as $fact) {
        expect($html)->toContain($fact);
    }
    expect(strpos($html, 'began in 2021'))->toBeLessThan((int) strpos($html, '15 November 2026'));
    expect($html)->not->toMatch('/\bCEO\b/');
    expect($html)->not->toContain('mbygpageant.com');
});

it('has the articles on the finale, the camp, the queens’ projects and the Afro-Arts Gala', function () {
    foreach ([
        'inside-the-ceremonial-experience-2026' => ['The Ceremonial Experience', 'Adire carpet at 12 noon', 'Temiloluwa Idowu Daramola'],
        'inside-the-2026-camp' => ['CPR', 'Adigun Oro', 'Miss Influential'],
        'beyond-the-crown-the-queens-projects' => ['Many Seeds, One Forest', 'first of its queens in five years', 'Queen Itunu Owoyomi'],
        'afro-arts-gala-first-edition' => ['The Jagz', 'creatives symposium', '12 September'],
    ] as $slug => $facts) {
        $html = (string) get("/en/blog/$slug")->assertOk()->getContent();

        foreach ($facts as $fact) {
            expect($html)->toContain($fact);
        }
        expect($html)->toContain('Official MBYG Facebook page');
    }
});

it('puts the newest article first and the latest event of the pageant before older ones', function () {
    $html = (string) get('/en/blog')->getContent();

    expect(strpos($html, 'The Most Beautiful Yoruba Girl in dates'))->toBeLessThan((int) strpos($html, 'Inside The Ceremonial Experience'));
    expect(strpos($html, 'Inside The Ceremonial Experience'))->toBeLessThan((int) strpos($html, 'Afro-Arts Gala 1.0'));
    expect(strpos($html, 'Afro-Arts Gala 1.0'))->toBeLessThan((int) strpos($html, 'Why Queen Mide Adeleke'));
});

it('gives every article its own cover, so no picture repeats on the page, and has each cover in both sizes', function () {
    $images = array_values(array_filter(array_column(config()->array('blog.posts'), 'image'), 'is_string'));

    expect($images)->toHaveCount(count(array_unique($images)));

    foreach ($images as $image) {
        expect(file_exists(public_path("images/$image.webp")))->toBeTrue();
        expect(file_exists(public_path("images/$image-sm.webp")))->toBeTrue();
    }
});

it('shows the camp photographs under the camp article, each described, with its size so the page does not jump', function () {
    $html = (string) get('/en/blog/inside-the-2026-camp')->assertOk()->getContent();

    expect(substr_count($html, 'images/blog/camp/camp-'))->toBe(4);
    expect($html)->toContain('alt="Six contestants in a row, their sashes reading Eko, Oyo, Ekiti, Ondo, Kwara and Osun"');
    expect($html)->toContain('width="900" height="1200"');
    expect($html)->toContain('six in all');

    foreach (['camp-1', 'camp-2', 'camp-3', 'camp-4'] as $name) {
        expect(file_exists(public_path("images/blog/camp/$name.webp")))->toBeTrue();
    }
    expect(substr_count((string) get('/en/blog/inside-the-ceremonial-experience-2026')->getContent(), 'images/blog/camp/'))->toBe(0);
});

it('marks a description that is only in English on the Yoruba page, and skips a photograph that is incomplete or has an unsafe name', function () {
    $yoruba = (string) get('/yo/blog/inside-the-2026-camp')->getContent();
    expect($yoruba)->toMatch('/<img [^>]*lang="en"/');

    config(['blog.posts.2.photos' => [
        ['name' => '../../etc/passwd', 'size' => [10, 10], 'alt' => ['en' => 'x']],
        ['name' => 'camp/camp-1', 'size' => [0, 5], 'alt' => ['en' => 'x']],
        ['name' => 'camp/camp-1', 'size' => [900, 1200]],
        ['name' => 'camp/camp-1', 'size' => [900, 1200], 'alt' => ['en' => 'Kept']],
    ]]);

    $html = (string) get('/en/blog/inside-the-2026-camp')->getContent();
    expect(substr_count($html, 'images/blog/camp/'))->toBe(1);
    expect($html)->toContain('alt="Kept"');
});
