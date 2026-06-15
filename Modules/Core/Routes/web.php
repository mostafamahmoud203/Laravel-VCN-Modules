<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/_health', fn () => response()->json([
    'status' => 'ok',
    'module' => 'Core',
]));
