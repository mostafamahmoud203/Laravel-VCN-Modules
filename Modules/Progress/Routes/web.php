<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Progress\Controllers\ProgressController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProgressController::class, 'dashboard'])->name('dashboard');
});

Route::middleware(['auth', 'enrolled'])->group(function () {
    Route::post('/courses/{course}/lessons/{lesson}/complete', [ProgressController::class, 'complete'])
        ->name('lessons.complete');
});
