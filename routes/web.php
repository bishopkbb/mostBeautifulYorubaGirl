<?php

use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::withoutMiddleware('web')->group(function () {
    Route::get('/health', HealthController::class);
    Route::get('/health/scheduler', [HealthController::class, 'scheduler']);
});

Route::get('/', function () {
    return view('welcome');
});
