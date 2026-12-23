<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContestantsController;
use App\Http\Controllers\EditionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TicketsController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::withoutMiddleware('web')->group(function () {
    Route::get('/health', HealthController::class);
    Route::get('/health/scheduler', [HealthController::class, 'scheduler']);
});

Route::middleware([SetLocale::class, 'throttle:pages', 'cache.headers:public;s_maxage=60'])->group(function () {
    Route::get('/', PageController::class)->defaults('locale', 'en')->defaults('view', 'welcome');

    Route::prefix('{locale}')->where(['locale' => collect(config()->array('app.locales'))->join('|')])->group(function () {
        Route::get('/', PageController::class)->defaults('view', 'welcome')->name('home');
        Route::get('/about', PageController::class)->defaults('view', 'about')->name('about');
        Route::get('/rules', PageController::class)->defaults('view', 'rules')->name('rules');
        Route::get('/business', PageController::class)->defaults('view', 'business')->name('business');
        Route::get('/services', PageController::class)->defaults('view', 'services')->name('services');
        Route::get('/contact', ContactController::class)->name('contact');
        Route::get('/privacy', PageController::class)->defaults('view', 'privacy')->name('privacy');
        Route::get('/terms', PageController::class)->defaults('view', 'terms')->name('terms');
        Route::get('/archive', ArchiveController::class)->name('archive');
        Route::get('/contestants', ContestantsController::class)->name('contestants');
        Route::get('/tickets', TicketsController::class)->name('tickets');
        Route::get('/gallery', GalleryController::class)->name('gallery');
        Route::get('/blog', [BlogController::class, 'index'])->name('blog');
        Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('blog.post');
    });
});

// The contestant area: forms that will carry a session and a token, so never shared or kept (4.1). The language is in the address (D-67).
Route::middleware([SetLocale::class, 'throttle:pages', 'cache.headers:no_store;private'])
    ->prefix('{locale}/account')->where(['locale' => collect(config()->array('app.locales'))->join('|')])
    ->group(function () {
        Route::get('/register', PageController::class)->defaults('view', 'account.register')->name('register');
        Route::get('/login', PageController::class)->defaults('view', 'account.login')->name('login');
    });

// A window can open or close at any second, so this page may be shared for 5 seconds only (7.3).
Route::middleware([SetLocale::class, 'throttle:pages', 'cache.headers:public;s_maxage=5'])
    ->prefix('{locale}')->where(['locale' => collect(config()->array('app.locales'))->join('|')])
    ->group(function () {
        Route::get('/edition', EditionController::class)->name('edition');
    });
