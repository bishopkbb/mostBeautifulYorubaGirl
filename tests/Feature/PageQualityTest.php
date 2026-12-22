<?php

use function Pest\Laravel\get;

function pageQuery(string $path): DOMXPath
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="utf-8"?>'.get($path)->assertOk()->getContent());

    return new DOMXPath($dom);
}

/** @return list<DOMElement> */
function elementsOf(DOMXPath $page, string $query): array
{
    $found = [];
    $nodes = $page->query($query);

    if ($nodes === false) {
        return [];
    }

    foreach ($nodes as $node) {
        if ($node instanceof DOMElement) {
            $found[] = $node;
        }
    }

    return $found;
}

it('describes the page for search and sharing in each language', function (string $path, string $locale, string $region) {
    $html = (string) get($path)->getContent();

    expect($html)->toContain('<html lang="'.$locale.'"');
    expect($html)->toContain('<link rel="canonical" href="'.url($path).'">');
    expect($html)->toContain('hreflang="en" href="'.url('/en').'"');
    expect($html)->toContain('hreflang="yo" href="'.url('/yo').'"');
    expect($html)->toContain('hreflang="x-default" href="'.url('/en').'"');
    expect($html)->toContain('<meta property="og:locale" content="'.$region.'">');
    expect($html)->toContain('<meta property="og:image" content="'.asset('images/og.jpg').'">');
    expect($html)->toContain('<meta name="twitter:card" content="summary_large_image">');
})->with([
    'English' => ['/en', 'en', 'en_NG'],
    'Yoruba' => ['/yo', 'yo', 'yo_NG'],
]);

it('gives each language its own title and a description of a sensible length', function () {
    $titles = [];

    foreach (['/en', '/yo'] as $path) {
        $page = pageQuery($path);
        $title = trim(elementsOf($page, '//title')[0]->textContent);
        $description = elementsOf($page, '//meta[@name="description"]')[0]->getAttribute('content');

        expect(mb_strlen($title))->toBeGreaterThan(20)->toBeLessThanOrEqual(75);
        expect(mb_strlen($description))->toBeGreaterThan(60)->toBeLessThanOrEqual(160);
        $titles[] = $title;
    }
    expect($titles[0])->not->toBe($titles[1]);
});

it('has a picture for sharing on disk at the size it announces', function () {
    $size = getimagesize(public_path('images/og.jpg'));

    expect($size)->toBeArray();
    expect(is_array($size) ? array_slice($size, 0, 2) : [])->toBe([1200, 630]);
    expect(filesize(public_path('images/og.jpg')))->toBeLessThan(300_000);
});

it('offers a skip link first, to a main area that can take focus', function () {
    $page = pageQuery('/en');
    $first = elementsOf($page, '//body//a')[0];

    expect($first->getAttribute('href'))->toBe('#main');
    expect(trim($first->textContent))->toBe('Skip to the main content');
    expect(elementsOf($page, '//main[@id="main"][@tabindex="-1"]'))->toHaveCount(1);
});

it('has one top heading and never skips a level', function (string $path) {
    $levels = array_map(fn (DOMElement $heading) => (int) substr($heading->nodeName, 1), elementsOf(pageQuery($path), '//h1|//h2|//h3|//h4|//h5|//h6'));

    expect(array_count_values($levels)[1] ?? 0)->toBe(1);
    expect($levels[0])->toBe(1);
    foreach ($levels as $index => $level) {
        if ($index > 0) {
            expect($level)->toBeLessThanOrEqual($levels[$index - 1] + 1);
        }
    }
})->with(['/en', '/yo']);

it('uses no id twice, and every section names itself with a heading that exists', function () {
    $page = pageQuery('/en');
    $ids = array_map(fn (DOMElement $element) => $element->getAttribute('id'), elementsOf($page, '//*[@id]'));

    expect($ids)->toBe(array_values(array_unique($ids)));
    foreach (elementsOf($page, '//section[@aria-labelledby]') as $section) {
        expect($ids)->toContain($section->getAttribute('aria-labelledby'));
    }
});

it('gives every picture a description and a size, and no two navigation landmarks the same name', function () {
    $page = pageQuery('/en');

    foreach (elementsOf($page, '//img') as $image) {
        expect($image->hasAttribute('alt'))->toBeTrue();
        expect($image->getAttribute('width'))->not->toBe('');
        expect($image->getAttribute('height'))->not->toBe('');
    }

    $names = array_map(fn (DOMElement $nav) => $nav->getAttribute('aria-label'), elementsOf($page, '//nav'));
    expect($names)->toBe(array_values(array_unique($names)));
    expect($names)->not->toContain('');
});
