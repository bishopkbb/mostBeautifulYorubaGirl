<?php

namespace App\Http;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

final class RateLimits
{
    public static function register(): void
    {
        RateLimiter::for('pages', fn (Request $r) => Limit::perMinute(300)->by(self::address($r)));
        RateLimiter::for('polling', fn (Request $r) => Limit::perMinute(60)->by(self::address($r)));
        RateLimiter::for('forms', fn (Request $r) => Limit::perHour(3)->by(self::address($r)));
        RateLimiter::for('sign-up', fn (Request $r) => Limit::perHour(5)->by(self::address($r)));
        RateLimiter::for('sign-in', fn (Request $r) => self::present([
            self::on(self::input($r, 'email'), fn (string $email) => Limit::perMinutes(15, 10)->by("account:$email")),
        ]));
        RateLimiter::for('dashboard-sign-in', fn (Request $r) => self::present([
            self::on(self::input($r, 'email'), fn (string $email) => Limit::perMinutes(15, 5)->by("account:$email")),
            Limit::perMinutes(15, 5)->by('address:'.self::address($r)),
        ]));
        RateLimiter::for('code-send', fn (Request $r) => self::present([
            self::on(self::input($r, 'contact'), fn (string $contact) => Limit::perMinutes(15, 3)->by("contact-15m:$contact")),
            self::on(self::input($r, 'contact'), fn (string $contact) => Limit::perDay(10)->by("contact-day:$contact")),
            self::on($r->cookies->getString('device'), fn (string $device) => Limit::perHour(5)->by("device:$device")),
            Limit::perHour(20)->by('address:'.self::address($r)),
        ]));
        RateLimiter::for('checkout-start', fn (Request $r) => self::present([
            self::on($r->cookies->getString('device'), fn (string $device) => Limit::perHour(10)->by("device:$device")),
            self::on(self::input($r, 'contact'), fn (string $contact) => Limit::perHour(20)->by("contact:$contact")),
            Limit::perHour(60)->by('address:'.self::address($r)),
        ]));
        RateLimiter::for('order-lookup', fn (Request $r) => self::present([
            self::on(self::input($r, 'contact'), fn (string $contact) => Limit::perDay(5)->by("contact:$contact")),
            Limit::perDay(20)->by('address:'.self::address($r)),
        ]));
        RateLimiter::for('scanner', fn (Request $r) => Limit::perSecond(5)->by($r->bearerToken() ?? self::address($r)));
        RateLimiter::for('notices', fn (Request $r) => Limit::perMinute(10000)->by(self::address($r)));
    }

    private static function address(Request $request): string
    {
        return $request->ip() ?? 'unknown';
    }

    private static function input(Request $request, string $name): string
    {
        return $request->string($name)->trim()->lower()->toString();
    }

    /** @param callable(string): Limit $limit */
    private static function on(string $subject, callable $limit): ?Limit
    {
        return $subject === '' ? null : $limit($subject);
    }

    /**
     * @param  list<Limit|null>  $limits
     * @return list<Limit>
     */
    private static function present(array $limits): array
    {
        return array_values(array_filter($limits));
    }
}
