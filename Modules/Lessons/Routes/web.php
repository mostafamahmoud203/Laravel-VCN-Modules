<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Lessons\Controllers\LessonController;

Route::middleware(['auth', 'enrolled'])->group(function () {
    Route::get('/courses/{course}/lessons', [LessonController::class, 'index'])->name('lessons.index');
    Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
});
