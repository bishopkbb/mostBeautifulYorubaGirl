<?php

use function Pest\Laravel\get;

it('names the convener and her role in the language of the page', function (string $path, string $role, string $first) {
    get($path)->assertSee('Queen Mide Adeleke')->assertSee('id="welcome"', false)->assertSee($role)->assertSee($first)->assertSee('id="convener-title"', false);
})->with([
    'English' => ['/en', 'Convener', 'Thank you for your interest in The Most Beautiful Yoruba Girl'],
    'Yoruba' => ['/yo', 'Alákòóso', 'O ṣeun fún ìfẹ́ tí o ní'],
]);

it('shows her portrait in two sizes, described, with its dimensions so the page does not jump', function () {
    $html = (string) get('/en')->getContent();
    preg_match('/<img[^>]*convener\.webp[^>]*>/s', $html, $image);

    foreach (['convener-sm.webp', 'width="960"', 'height="1200"', 'loading="lazy"', 'alt="Queen Mide Adeleke, Convener'] as $part) {
        expect($image[0] ?? '')->toContain($part);
    }
    expect(file_exists(public_path('images/convener.webp')))->toBeTrue()
        ->and(file_exists(public_path('images/convener-sm.webp')))->toBeTrue();
});

it('says she is also known as the Queen Mother, in both languages', function () {
    get('/en')->assertSee('Also known as the Queen Mother');
    get('/yo')->assertSee('Tí a tún ń pè ní Queen Mother');
});
