<?php

use Illuminate\Routing\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route as Router;
use Tests\Support\RouteCatalogue;

/** @return array<string, Route> */
function appRoutes(): array
{
    $routes = [];

    foreach (Router::getRoutes()->getRoutes() as $route) {
        foreach (array_diff($route->methods(), ['HEAD']) as $method) {
            $routes[$method.' /'.ltrim($route->uri(), '/')] = $route;
        }
    }

    return $routes;
}

/** @return list<string> */
function middlewareOf(Route $route): array
{
    return array_values(array_filter($route->gatherMiddleware(), 'is_string'));
}

it('lists every route in the catalogue', function () {
    expect(array_values(array_diff(array_keys(appRoutes()), array_keys(RouteCatalogue::rows()))))->toBe([]);
});

it('has no catalogue row for a route that does not exist', function () {
    expect(array_values(array_diff(array_keys(RouteCatalogue::rows()), array_keys(appRoutes()))))->toBe([]);
});

it('attaches the limiter each row declares and no other', function () {
    foreach (appRoutes() as $key => $route) {
        $declared = RouteCatalogue::rows()[$key]['limit'] ?? null;
        $attached = array_map(
            fn (string $middleware) => substr($middleware, strlen('throttle:')),
            array_values(array_filter(middlewareOf($route), fn (string $m) => str_starts_with($m, 'throttle:'))),
        );

        expect($attached)->toBe($declared === null ? [] : [$declared], $key);
    }
});

it('names only limiters that exist and explains every row without one', function () {
    foreach (RouteCatalogue::rows() as $key => $row) {
        if ($row['limit'] === null) {
            expect($row['why'] ?? '')->not->toBe('', $key);

            continue;
        }

        expect(RateLimiter::limiter($row['limit']))->not->toBeNull($key);
    }
});

it('shares only the pages the catalogue marks public', function () {
    foreach (appRoutes() as $key => $route) {
        $public = array_values(array_filter(middlewareOf($route), fn (string $m) => str_starts_with($m, 'cache.headers:public')));
        $declared = RouteCatalogue::rows()[$key]['cache'] ?? null;

        if ($declared === 'public') {
            expect($public)->toHaveCount(1, $key)
                ->and($public[0])->toContain('s_maxage')
                ->and($route->methods())->toContain('GET');
        } else {
            expect($public)->toBe([], $key);
        }
    }
});
