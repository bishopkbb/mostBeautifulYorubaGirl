<?php

use App\Http\Controllers\HealthController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::withoutMiddleware('web')->group(function () {
    Route::get('/health', HealthController::class);
    Route::get('/health/scheduler', [HealthController::class, 'scheduler']);
});

Route::middleware([SetLocale::class, 'throttle:pages', 'cache.headers:public;s_maxage=60'])->group(function () {
    Route::get('/', fn () => view('welcome'))->defaults('locale', 'en');

    Route::prefix('{locale}')->where(['locale' => collect(config()->array('app.locales'))->join('|')])->group(function () {
        Route::get('/', fn () => view('welcome'))->name('home');
    });
});
