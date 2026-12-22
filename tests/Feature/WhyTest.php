<?php

use function Pest\Laravel\get;

it('says why to join, in the language of the page, with a way to read more', function (string $path, string $title, string $more, string $about) {
    get($path)->assertSee($title)->assertSee($more)->assertSee('href="'.url($about).'"', false)->assertSee('id="why-title"', false);
})->with([
    'English' => ['/en', 'Why Join Our Pageant?', 'Read more', '/en/about'],
    'Yoruba' => ['/yo', 'Kí Ló Dé Tí O Fi Yẹ Kí O Darapọ̀?', 'Ka síwájú', '/yo/about'],
]);

it('describes the photograph, gives both sizes, and keeps its shape so the page does not jump', function () {
    $html = (string) get('/en')->getContent();
    preg_match('/<img[^>]*why\.webp[^>]*>/s', $html, $image);

    foreach (['data-parallax', 'why-sm.webp 1000w', 'width="2000"', 'height="1156"', 'loading="lazy"', 'alt="The crowned queen'] as $part) {
        expect($image[0] ?? '')->toContain($part);
    }
    expect(file_exists(public_path('images/why.webp')))->toBeTrue()
        ->and(file_exists(public_path('images/why-sm.webp')))->toBeTrue();
});
