<?php

use App\Blog\Posts;
use App\Preview\SiteExporter;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;

/** The site saved once for the tests that read it, in a folder removed when the run ends. */
function savedSite(?string $url = null, bool $relative = false): string
{
    /** @var array<string, string> $folders */
    static $folders = [];

    $key = ($url ?? 'root').($relative ? '-relative' : '');

    if (! isset($folders[$key])) {
        $folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mbyg-export-'.bin2hex(random_bytes(4));
        $arguments = ['--to' => $folder] + ($url === null ? [] : ['--url' => $url]) + ($relative ? ['--relative' => true] : []);

        expect(Artisan::call('site:export', $arguments))->toBe(0);
        $folders[$key] = $folder;
        register_shutdown_function(fn () => (new Filesystem)->deleteDirectory($folder));
    }

    return $folders[$key];
}

/** @return list<string> every page saved, as a path from the root of the folder */
function savedPages(string $folder): array
{
    $pages = [];

    foreach ((new Filesystem)->allFiles($folder) as $file) {
        if ($file->getFilename() === 'index.html') {
            $pages[] = str_replace('\\', '/', substr($file->getPath(), strlen($folder)));
        }
    }

    return $pages;
}

it('saves every page of the site in both languages, with the root as the English home page', function () {
    $folder = savedSite();
    $pages = savedPages($folder);

    foreach (app(SiteExporter::class)->pages() as $page) {
        expect(file_exists("$folder$page/index.html"))->toBeTrue($page);
    }
    foreach (['about', 'rules', 'archive', 'contestants', 'tickets', 'gallery', 'blog', 'business', 'services', 'contact', 'privacy', 'terms', 'edition', 'account/register', 'account/login'] as $page) {
        expect($pages)->toContain("/en/$page")->toContain("/yo/$page");
    }
    expect($pages)->toContain('')->toContain('/en')->toContain('/yo');
    expect(file_get_contents("$folder/index.html"))->toContain('lang="en"');
    expect(file_exists("$folder/404.html"))->toBeTrue();
});

it('saves each article of the blog in both languages, and finds pages from the routes so none is forgotten', function () {
    $folder = savedSite();
    $slugs = array_column(app(Posts::class)->all(), 'slug');

    expect($slugs)->not->toBe([]);
    foreach ($slugs as $slug) {
        expect(file_exists("$folder/en/blog/$slug/index.html"))->toBeTrue();
        expect(file_exists("$folder/yo/blog/$slug/index.html"))->toBeTrue();
    }

    $routed = array_filter(Route::getRoutes()->getRoutes(), fn ($route) => in_array('GET', $route->methods(), true) && str_starts_with($route->uri(), '{locale}') && ! str_contains(substr($route->uri(), 8), '{'));

    foreach ($routed as $route) {
        expect(file_exists($folder.'/en'.rtrim(substr($route->uri(), 8), '/').'/index.html'))->toBeTrue($route->uri());
    }
});

it('keeps every page from search engines and says on each that it is a preview', function () {
    $folder = savedSite();

    foreach (savedPages($folder) as $page) {
        $html = (string) file_get_contents("$folder$page/index.html");

        expect($html)->toContain('<meta name="robots" content="noindex">');
        expect($html)->toContain('Preview of the site, not the live one');
    }
    expect(file_get_contents("$folder/robots.txt"))->toBe("User-agent: *\nDisallow: /\n");
    expect(file_get_contents("$folder/404.html"))->toContain('noindex');
});

it('leaves no address of the machine in any page, and starts every link from the root when no address is given', function () {
    $folder = savedSite();

    foreach (savedPages($folder) as $page) {
        $html = (string) file_get_contents("$folder$page/index.html");

        expect($html)->not->toContain('preview.invalid');
        expect($html)->not->toContain('127.0.0.1');
        expect($html)->not->toContain('localhost');
    }
    expect((string) file_get_contents("$folder/en/about/index.html"))->toContain('href="/en/rules"');
});

it('writes whole links for the address given, including the picture shown when a link is shared', function () {
    $folder = savedSite('https://mbyg-preview.netlify.app');
    $html = (string) file_get_contents("$folder/en/about/index.html");

    expect($html)->toContain('href="https://mbyg-preview.netlify.app/en/rules"');
    expect($html)->toContain('content="https://mbyg-preview.netlify.app/images/og.jpg"');
    expect($html)->not->toContain('preview.invalid');
});

it('has every link and picture of every page, so nothing in the preview leads nowhere', function () {
    $folder = savedSite();
    $missing = [];

    foreach (savedPages($folder) as $page) {
        $html = (string) file_get_contents("$folder$page/index.html");

        preg_match_all('/(?:href|src)="(\/[^"#?]*)/', $html, $matches);

        foreach (array_unique($matches[1]) as $address) {
            $address = rawurldecode($address);
            $found = is_file($folder.$address) || is_file(rtrim($folder.$address, '/').'/index.html');

            if (! $found) {
                $missing[] = "$page -> $address";
            }
        }
    }

    expect($missing)->toBe([]);
});

it('sends the styles, the scripts, the pictures and the icons, and not the entry point of the server', function () {
    $folder = savedSite();

    expect(file_exists("$folder/build/manifest.json"))->toBeTrue();
    expect(file_exists("$folder/images/og.jpg"))->toBeTrue();
    expect(file_exists("$folder/favicon.ico"))->toBeTrue();
    foreach (['index.php', 'hot', 'storage'] as $private) {
        expect(file_exists("$folder/$private"))->toBeFalse($private);
    }
    expect(file_get_contents("$folder/_headers"))->toContain('/build/*')->toContain('immutable');
});

it('saves the page for an address that does not exist without the reference of the export', function () {
    $html = (string) file_get_contents(savedSite().'/404.html');

    expect($html)->toContain('Page not found')->toContain('Go to the home page');
    expect($html)->not->toContain('Reference:');
});

it('empties only a folder that an earlier export made, and refuses any other that holds files', function () {
    $folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mbyg-keep-'.bin2hex(random_bytes(4));
    $files = new Filesystem;

    $files->ensureDirectoryExists($folder);
    $files->put("$folder/notes.txt", 'mine');

    expect(Artisan::call('site:export', ['--to' => $folder]))->toBe(1);
    expect(file_get_contents("$folder/notes.txt"))->toBe('mine');
    expect($files->exists("$folder/index.html"))->toBeFalse();

    $files->delete("$folder/notes.txt");
    expect(Artisan::call('site:export', ['--to' => $folder]))->toBe(0);
    $files->put("$folder/old-page.html", 'old');
    expect(Artisan::call('site:export', ['--to' => $folder]))->toBe(0);
    expect($files->exists("$folder/old-page.html"))->toBeFalse();
    expect($files->exists("$folder/index.html"))->toBeTrue();

    $files->deleteDirectory($folder);
});

it('refuses an address that is not a secure host', function (string $url) {
    $folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mbyg-bad-'.bin2hex(random_bytes(4));

    expect(Artisan::call('site:export', ['--to' => $folder, '--url' => $url]))->toBe(1);
    expect(is_dir($folder))->toBeFalse();
})->with(['http://example.com', 'https://example.com/en', 'example.com', 'https://exa mple.com']);

/** Where an address written on a page leads, as a path in the saved folder. */
function leadsTo(string $folder, string $page, string $address): string
{
    $parts = array_values(array_filter(explode('/', $folder.$page), fn (string $part) => $part !== ''));

    foreach (explode('/', $address) as $step) {
        if ($step === '..') {
            array_pop($parts);
        } elseif ($step !== '.' && $step !== '') {
            $parts[] = $step;
        }
    }

    return (str_starts_with($folder, '/') ? '/' : '').implode('/', $parts);
}

it('writes every link from its page when asked, so the folder works in any subfolder or from a disk', function () {
    $folder = savedSite(relative: true);
    $missing = [];
    $fromRoot = [];

    foreach (savedPages($folder) as $page) {
        $html = (string) file_get_contents("$folder$page/index.html");

        preg_match_all('/\b(?:href|src|data-src)="([^"#?]*)/', $html, $matches);

        foreach (array_unique($matches[1]) as $address) {
            if ($address === '' || preg_match('#^(https?:|mailto:|tel:|//)#', $address) === 1) {
                continue;
            }
            if (str_starts_with($address, '/')) {
                $fromRoot[] = "$page -> $address";

                continue;
            }
            if (! is_file(str_replace('\\', '/', leadsTo(str_replace('\\', '/', $folder), $page, $address)))) {
                $missing[] = "$page -> $address";
            }
        }
    }

    expect($fromRoot)->toBe([]);
    expect($missing)->toBe([]);
});

it('names the file of every page it links to, and reaches its pictures and styles from any depth', function () {
    $folder = savedSite(relative: true);

    expect((string) file_get_contents("$folder/index.html"))->toContain('href="./en/about/index.html"')->toContain('./build/assets/');
    expect((string) file_get_contents("$folder/en/about/index.html"))->toContain('href="../../en/rules/index.html"')->toContain('../../build/assets/')->toContain('../../images/');
    expect((string) file_get_contents("$folder/yo/blog/inside-the-2026-camp/index.html"))->toContain('../../../images/blog/camp/camp-1.webp');
    expect((string) file_get_contents("$folder/en/about/index.html"))->toMatch('/srcset="[^"]*\.\.\/\.\.\/images\/[^"]*"/');
});

it('names the fonts of the styles from their own folder when the links are relative', function () {
    $folder = savedSite(relative: true);
    $styles = glob("$folder/build/assets/*.css") ?: [];

    expect($styles)->not->toBe([]);
    foreach ($styles as $style) {
        $css = (string) file_get_contents($style);

        expect($css)->not->toContain('url(/build/');
        expect($css)->toContain('.woff2');
    }
    expect(array_sum(array_map(fn (string $style) => substr_count((string) file_get_contents($style), 'url(montserrat'), $styles)))->toBeGreaterThan(0);
});

it('keeps the root mode as it was, and gives a host that reads it a page for a missing address', function () {
    $folder = savedSite();

    expect((string) file_get_contents("$folder/en/about/index.html"))->toContain('href="/en/rules"');
    expect((string) file_get_contents("$folder/.htaccess"))->toContain('ErrorDocument 404 /404.html');
    expect(file_exists(savedSite(relative: true).'/.htaccess'))->toBeFalse();
});

it('refuses to make the links both from each page and whole', function () {
    $folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mbyg-both-'.bin2hex(random_bytes(4));

    expect(Artisan::call('site:export', ['--to' => $folder, '--url' => 'https://example.com', '--relative' => true]))->toBe(1);
    expect(is_dir($folder))->toBeFalse();
});
