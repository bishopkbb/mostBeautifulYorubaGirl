<?php

namespace Tests\Support;

/**
 * Every route of the application, as in 4.1. A route cannot exist without a row here, and a row cannot
 * outlive its route. `limit` names a limiter of App\Http\RateLimits, or is null with a `why`.
 * `cache` is `public` (shared cache, needs cache.headers:public) or `private`.
 */
final class RouteCatalogue
{
    /** @return array<string, array{limit: string|null, cache: string, why?: string}> */
    public static function rows(): array
    {
        return [
            'GET /' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/about' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/rules' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/business' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/services' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/contact' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/privacy' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/terms' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/archive' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/contestants' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/tickets' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/gallery' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/blog' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/blog/{slug}' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /{locale}/account/register' => ['limit' => 'pages', 'cache' => 'private'],
            'GET /{locale}/account/login' => ['limit' => 'pages', 'cache' => 'private'],
            'GET /{locale}/edition' => ['limit' => 'pages', 'cache' => 'public'],
            'GET /health' => ['limit' => null, 'why' => 'It must answer when Redis is down', 'cache' => 'private'],
            'GET /health/scheduler' => ['limit' => null, 'why' => 'It must answer when Redis is down', 'cache' => 'private'],
        ];
    }
}
