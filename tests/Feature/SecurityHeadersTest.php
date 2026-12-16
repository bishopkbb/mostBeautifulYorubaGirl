<?php

use Illuminate\Support\Facades\Vite;

use function Pest\Laravel\get;

it('sends the fixed security headers', function () {
    get('/')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
});

it('restricts the content policy and ties it to the request nonce', function () {
    $csp = get('/')->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("default-src 'self'")
        ->toContain("script-src 'self' 'nonce-".Vite::cspNonce()."'")
        ->toContain("style-src 'self' 'nonce-".Vite::cspNonce()."'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("object-src 'none'")
        ->toContain("form-action 'self'");
});

it('changes the nonce on every request', function () {
    $first = get('/')->headers->get('Content-Security-Policy');
    $second = get('/')->headers->get('Content-Security-Policy');

    expect($first)->not->toBe($second);
});

it('sends strict transport security over https only', function () {
    get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
});

it('sends no referrer from order and checkout pages', function (string $path) {
    get($path)->assertHeader('Referrer-Policy', 'no-referrer');
})->with(['/orders/lookup', '/orders/abc', '/checkout/return', '/tickets/abc/qr']);

it('allows the camera on the scanner page only', function () {
    get('/scan')->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), payment=()');
});

it('adds the headers to error responses', function () {
    get('/no-such-page')->assertNotFound()->assertHeader('X-Frame-Options', 'DENY');
});

it('marks session cookies secure, http only and same site', function () {
    expect(config('session.secure'))->toBeTrue()
        ->and(config('session.http_only'))->toBeTrue()
        ->and(config('session.same_site'))->toBe('lax');
});
