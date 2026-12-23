<?php

namespace App\Preview;

use App\Blog\Posts;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use RuntimeException;

/**
 * Saves the public pages of the site as ready files, to put on any static host as a preview for the people who have to approve
 * the front end. Every page is made by the site itself, in both languages, so it cannot differ from the live one. The files
 * carry a notice, are kept from search engines, and are written into a folder that this class marks, so that it never empties
 * a folder that holds anything else.
 */
final class SiteExporter
{
    /** The address the pages are made under; it is replaced in every page, by nothing (links from the root) or by the address given. */
    public const ORIGIN = 'http://preview.invalid';

    public const MARKER = '.mbyg-preview';

    /** What of `public` is not sent: the entry point of the server, its settings and what is written there at run time. */
    private const NOT_SENT = ['index.php', '.htaccess', 'web.config', 'hot', 'storage', 'robots.txt'];

    public function __construct(private readonly Filesystem $files) {}

    /**
     * The address of every page to save, found in the routes so that a page added later is never forgotten: the pages with no
     * parameter but the language, and each article of the blog. The root address is the English home page.
     *
     * @return list<string>
     */
    public function pages(): array
    {
        $pages = [];
        $locales = array_values(array_filter(config()->array('app.locales'), 'is_string'));

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $path = $this->pagePath($route);

            if ($path === null) {
                continue;
            }

            foreach ($locales as $locale) {
                $pages[] = rtrim("/$locale$path", '/');
            }
        }

        foreach (app(Posts::class)->all() as $post) {
            foreach ($locales as $locale) {
                $pages[] = "/$locale/blog/{$post['slug']}";
            }
        }

        sort($pages);

        return array_values(array_unique($pages));
    }

    /** The path after the language of a page that has no other parameter, or null for any other route. */
    private function pagePath(LaravelRoute $route): ?string
    {
        if (! in_array('GET', $route->methods(), true) || ! str_starts_with($route->uri(), '{locale}')) {
            return null;
        }

        $path = substr($route->uri(), strlen('{locale}'));

        return str_contains($path, '{') ? null : $path;
    }

    /**
     * Writes the site into `$folder`. With `$url` the links and the addresses for sharing are whole ones, for the web address
     * the preview will have. With `$relative` every link is written from the page that holds it, so the folder works wherever
     * it is put: in a subfolder of a host, or opened from a disk. Otherwise every link starts from the root of the host.
     *
     * @return array{pages: int, files: int}
     */
    public function export(string $folder, ?string $url = null, bool $relative = false): array
    {
        // The site limits how fast one visitor may ask for pages. One export is one visitor asking for them all, so the limit
        // is lifted while it runs and put back after.
        $limit = RateLimiter::limiter('pages');
        RateLimiter::for('pages', fn () => Limit::none());

        try {
            return $this->write($folder, $url, $relative);
        } finally {
            if ($limit !== null) {
                RateLimiter::for('pages', $limit);
            }
        }
    }

    /** @return array{pages: int, files: int} */
    private function write(string $folder, ?string $url, bool $relative): array
    {
        $this->prepare($folder);
        $origin = $url === null ? '' : rtrim($url, '/');
        $written = 0;

        foreach ($this->pages() as $page) {
            $this->save($folder, $page, $this->render($page, $origin, $relative));
            $written++;
        }

        $this->save($folder, '', $this->render('/en', $origin, $relative, ''));
        $this->files->put("$folder/404.html", $this->notFound($origin, $relative));
        $this->files->put("$folder/robots.txt", "User-agent: *\nDisallow: /\n");
        $this->files->put("$folder/_headers", "/build/*\n  Cache-Control: public, max-age=31536000, immutable\n");

        if (! $relative) {
            $this->files->put("$folder/.htaccess", "ErrorDocument 404 /404.html\nOptions -Indexes\n");
        }

        $count = $this->copyAssets($folder);

        if ($relative) {
            $this->relativeStyles($folder);
        }

        return ['pages' => $written + 2, 'files' => $count];
    }

    /** A folder is emptied only if it is new, empty, or one that an earlier export marked. */
    private function prepare(string $folder): void
    {
        if ($this->files->isDirectory($folder)) {
            $entries = $this->files->files($folder, true);
            $subfolders = $this->files->directories($folder);

            if (($entries !== [] || $subfolders !== []) && ! $this->files->exists("$folder/".self::MARKER)) {
                throw new RuntimeException("The folder $folder holds files that an export did not make. Choose an empty folder or a new one.");
            }

            $this->files->deleteDirectory($folder, true);
        }

        $this->files->ensureDirectoryExists($folder);
        $this->files->put("$folder/".self::MARKER, "Made by site:export. This folder is emptied each time the export runs.\n");
    }

    /** `$saved` is where the page is saved when that is not where it is made, as the English home page is for the root. */
    private function render(string $page, string $origin, bool $relative, ?string $saved = null): string
    {
        $html = str_replace(self::ORIGIN, $origin, $this->fetch($page));

        return $this->prepareForPreview($relative ? $this->relative($html, $saved ?? $page) : $html);
    }

    /** The page as the site makes it. A page that is not answered with success is a fault in the site, so it stops the export. */
    private function fetch(string $page): string
    {
        $kernel = app(Kernel::class);
        $request = Request::create(self::ORIGIN.$page, 'GET');
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);

        if ($response->getStatusCode() !== 200) {
            throw new RuntimeException("The page $page answered {$response->getStatusCode()}, so it cannot be saved.");
        }

        return (string) $response->getContent();
    }

    /** The page a visitor sees for an address that does not exist, without the reference of this one request. */
    private function notFound(string $origin, bool $relative): string
    {
        $kernel = app(Kernel::class);
        $request = Request::create(self::ORIGIN.'/en/this-page-does-not-exist', 'GET');
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);

        $html = str_replace(self::ORIGIN, $origin, (string) $response->getContent());
        $html = (string) preg_replace('#<p class="mt-16[^>]*>.*?</p>#s', '', $html);

        return $this->prepareForPreview($relative ? $this->relative($html, '') : $html);
    }

    /** Every address that starts from the root becomes one that starts from the page, and a page address names its file. */
    private function relative(string $html, string $page): string
    {
        $depth = count(array_filter(explode('/', $page), fn (string $part) => $part !== ''));
        $prefix = $depth === 0 ? './' : str_repeat('../', $depth);

        $html = (string) preg_replace_callback('/\b(href|src|data-src|poster)="(\/[^"]*)"/', fn (array $found) => $found[1].'="'.$this->fromPage($found[2], $prefix).'"', $html);

        return (string) preg_replace_callback('/\bsrcset="([^"]*)"/', function (array $found) use ($prefix): string {
            $candidates = array_map(function (string $candidate) use ($prefix): string {
                [$address, $size] = array_pad(preg_split('/\s+/', trim($candidate), 2) ?: [], 2, '');

                return trim($this->fromPage($address, $prefix).' '.$size);
            }, explode(',', $found[1]));

            return 'srcset="'.implode(', ', $candidates).'"';
        }, $html);
    }

    private function fromPage(string $address, string $prefix): string
    {
        if (! str_starts_with($address, '/') || str_starts_with($address, '//')) {
            return $address;
        }

        preg_match('/^([^?#]*)(.*)$/', $address, $parts);
        $path = ltrim($parts[1] ?? '', '/');
        $rest = $parts[2] ?? '';

        if (preg_match('/\.[a-z0-9]+$/i', basename($path)) !== 1) {
            $path = ($path === '' ? '' : rtrim($path, '/').'/').'index.html';
        }

        return $prefix.$path.$rest;
    }

    /** The styles name their fonts from the root of the host; here they name them from their own folder. */
    private function relativeStyles(string $folder): void
    {
        foreach (glob("$folder/build/assets/*.css") ?: [] as $style) {
            $css = (string) preg_replace('#url\((["\']?)/build/assets/#', 'url($1', (string) file_get_contents($style));

            $this->files->put($style, $css);
        }
    }

    /** Keeps the page from search engines and says on the page that it is a preview. */
    private function prepareForPreview(string $html): string
    {
        if (! str_contains($html, 'name="robots"')) {
            $html = (string) preg_replace('#<head>#', "<head>\n    <meta name=\"robots\" content=\"noindex\">", $html, 1);
        }

        $notice = '<div role="note" style="position:fixed;bottom:12px;left:12px;z-index:9999;padding:6px 12px;border-radius:999px;background:#241a12;color:#fffdd0;font:600 12px/1.4 system-ui,sans-serif;letter-spacing:.04em;box-shadow:0 2px 8px rgba(0,0,0,.35)">Preview of the site, not the live one</div>';

        return (string) preg_replace('#</body>#', $notice."\n</body>", $html, 1);
    }

    /** A page becomes `folder/index.html`, so that every static host answers its address without an ending. */
    private function save(string $folder, string $page, string $html): void
    {
        $directory = $folder.$page;

        $this->files->ensureDirectoryExists($directory);
        $this->files->put("$directory/index.html", $html);
    }

    /** What the pages load: the styles, the scripts, the pictures, the video and the icons. */
    private function copyAssets(string $folder): int
    {
        $count = 0;

        foreach (glob(public_path('*'), GLOB_ONLYDIR) ?: [] as $directory) {
            $name = basename($directory);

            if (in_array($name, self::NOT_SENT, true)) {
                continue;
            }

            $this->files->copyDirectory($directory, "$folder/$name");
            $count += count($this->files->allFiles("$folder/$name"));
        }

        foreach ($this->files->files(public_path()) as $file) {
            if (! in_array($file->getFilename(), self::NOT_SENT, true)) {
                $this->files->copy($file->getPathname(), "$folder/".$file->getFilename());
                $count++;
            }
        }

        return $count;
    }
}
