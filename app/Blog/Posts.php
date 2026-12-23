<?php

namespace App\Blog;

use App\Time\Dates;
use Carbon\CarbonImmutable;

/**
 * The articles of `config/blog.php` in the language of the page, newest first. A text that is not written in the language
 * of the page falls back to English and the article says so (`english` is true), so the page can mark it `lang="en"`.
 *
 * @phpstan-type Link array{label: string, url: string}
 * @phpstan-type Press array{outlet: string, date: string, iso: string, headline: string, summary: string, url: string}
 * @phpstan-type Social array{date: string, iso: string, kind: string, by: string, account: string, platform: string, label: string|null, url: string}
 * @phpstan-type Image array{src: string, alt: string, width: int, height: int, english: bool}
 * @phpstan-type Post array{slug: string, date: string, iso: string, image: string, alt: string, title: string, summary: string, body: list<string>, photos: list<Image>, english: bool, source: Link|null, video: string|null}
 */
final class Posts
{
    /** @return list<Post> */
    public function all(): array
    {
        $posts = [];

        foreach (config()->array('blog.posts') as $entry) {
            $post = is_array($entry) ? $this->post($entry) : null;

            if ($post !== null) {
                $posts[] = $post;
            }
        }

        usort($posts, fn (array $first, array $second) => [$second['iso'], $first['slug']] <=> [$first['iso'], $second['slug']]);

        return $posts;
    }

    /**
     * The coverage by other publications, newest first. An entry without an https address is left out.
     *
     * @return list<Press>
     */
    public function press(): array
    {
        $items = [];

        foreach (config()->array('blog.press') as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            [$outlet, $date, $headline, $summary, $url] = [$entry['outlet'] ?? null, $entry['date'] ?? null, $entry['headline'] ?? null, $entry['summary'] ?? null, $entry['url'] ?? null];

            if (is_string($outlet) && is_string($date) && is_string($headline) && is_string($summary) && is_string($url) && str_starts_with($url, 'https://')) {
                $day = CarbonImmutable::parse($date, Dates::ZONE);
                $items[] = ['outlet' => $outlet, 'date' => Dates::readable($day, false), 'iso' => $day->toDateString(), 'headline' => $headline, 'summary' => $summary, 'url' => $url];
            }
        }

        usort($items, fn (array $first, array $second) => $second['iso'] <=> $first['iso']);

        return $items;
    }

    /**
     * The social media posts, newest first. Only an https address of Instagram (a post or a reel) or of Facebook (a post of
     * the pageant's page, or a reel) is accepted. The platform and the account are read from the address.
     *
     * @return list<Social>
     */
    public function social(): array
    {
        $items = [];

        foreach (config()->array('blog.social') as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            [$date, $kind, $by, $url, $label] = [$entry['date'] ?? null, $entry['kind'] ?? null, $entry['by'] ?? null, $entry['url'] ?? null, $entry['label'] ?? null];

            if (! is_string($date) || ! in_array($kind, ['reel', 'photo', 'carousel', 'post'], true) || ! is_string($by) || ! is_string($url)) {
                continue;
            }

            if (preg_match('#^https://www\.instagram\.com/([A-Za-z0-9._]+)/(?:reel|p)/[A-Za-z0-9_-]+/$#', $url, $match) === 1) {
                [$platform, $account] = ['instagram', $match[1]];
            } elseif (preg_match('#^https://www\.facebook\.com/(?:officialmbygpageant/posts/pfbid[A-Za-z0-9]+|reel/[0-9]+/)$#', $url) === 1) {
                [$platform, $account] = ['facebook', str_contains($url, '/officialmbygpageant/') ? 'officialmbygpageant' : ''];
            } else {
                continue;
            }

            $day = CarbonImmutable::parse($date, Dates::ZONE);
            $items[] = [
                'date' => Dates::readable($day, false),
                'iso' => $day->toDateString(),
                'kind' => $kind,
                'by' => $by,
                'account' => $account,
                'platform' => $platform,
                'label' => is_string($label) && $label !== '' ? $label : null,
                'url' => $url,
            ];
        }

        usort($items, fn (array $first, array $second) => [$second['iso'], $first['url']] <=> [$first['iso'], $second['url']]);

        return $items;
    }

    /** @return Post|null */
    public function find(string $slug): ?array
    {
        foreach ($this->all() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    /**
     * The other articles, newest first, at most `$limit`.
     *
     * @return list<Post>
     */
    public function others(string $slug, int $limit = 2): array
    {
        return array_slice(array_values(array_filter($this->all(), fn (array $post) => $post['slug'] !== $slug)), 0, $limit);
    }

    /**
     * @param  array<mixed>  $entry
     * @return Post|null
     */
    private function post(array $entry): ?array
    {
        $slug = $entry['slug'] ?? null;
        $date = $entry['date'] ?? null;
        $image = $entry['image'] ?? null;

        if (! is_string($slug) || preg_match('/^[a-z0-9-]+$/', $slug) !== 1 || ! is_string($date) || ! is_string($image)) {
            return null;
        }

        $title = $this->written($entry['title'] ?? null);
        $summary = $this->written($entry['summary'] ?? null);
        $body = $this->written($entry['body'] ?? null);

        if (! is_string($title[0]) || ! is_string($summary[0]) || ! is_array($body[0])) {
            return null;
        }

        $paragraphs = array_values(array_filter($body[0], 'is_string'));
        $alt = $this->written($entry['alt'] ?? null)[0];
        $source = $entry['source'] ?? null;
        $video = $entry['video'] ?? null;
        $day = CarbonImmutable::parse($date, Dates::ZONE);

        return [
            'slug' => $slug,
            'date' => Dates::readable($day, false),
            'iso' => $day->toDateString(),
            'image' => $image,
            'alt' => is_string($alt) ? $alt : '',
            'title' => $title[0],
            'summary' => $summary[0],
            'body' => $paragraphs,
            'photos' => $this->photos($entry['photos'] ?? null),
            'english' => $title[1] || $summary[1] || $body[1],
            'source' => is_array($source) && is_string($source['label'] ?? null) && is_string($source['url'] ?? null) && str_starts_with($source['url'], 'https://')
                ? ['label' => $source['label'], 'url' => $source['url']] : null,
            'video' => is_string($video) && str_starts_with($video, 'https://') ? $video : null,
        ];
    }

    /**
     * The pictures shown under an article, each with a description in the language of the page or else the English one.
     *
     * @return list<Image>
     */
    private function photos(mixed $photos): array
    {
        $images = [];

        foreach (is_array($photos) ? $photos : [] as $photo) {
            $size = is_array($photo) ? ($photo['size'] ?? null) : null;

            if (! is_array($photo) || ! is_string($photo['name'] ?? null) || preg_match('#^[a-z0-9/-]+$#', $photo['name']) !== 1
                || ! is_array($size) || ! is_int($size[0] ?? null) || ! is_int($size[1] ?? null) || $size[0] < 1 || $size[1] < 1) {
                continue;
            }

            [$alt, $english] = $this->written($photo['alt'] ?? null);

            if (is_string($alt)) {
                $images[] = ['src' => asset("images/blog/{$photo['name']}.webp"), 'alt' => $alt, 'width' => $size[0], 'height' => $size[1], 'english' => $english];
            }
        }

        return $images;
    }

    /**
     * A text of the language of the page, or else the English one, and whether it had to fall back.
     *
     * @return array{mixed, bool}
     */
    private function written(mixed $texts): array
    {
        if (! is_array($texts)) {
            return [null, false];
        }

        $locale = app()->getLocale();

        return isset($texts[$locale]) ? [$texts[$locale], false] : [$texts['en'] ?? null, $locale !== 'en'];
    }
}
