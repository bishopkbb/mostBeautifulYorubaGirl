<?php

namespace App\Providers;

use App\Database\Grants;
use App\Http\RateLimits;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimits::register();
        Event::listen(MigrationsEnded::class, fn () => Grants::apply());
    }
}
