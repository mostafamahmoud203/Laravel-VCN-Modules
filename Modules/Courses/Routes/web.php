<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Courses\Controllers\CourseController;

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
