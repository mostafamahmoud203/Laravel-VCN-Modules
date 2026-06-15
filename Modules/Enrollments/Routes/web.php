<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Enrollments\Controllers\EnrollmentController;

Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('enroll.store');
});
