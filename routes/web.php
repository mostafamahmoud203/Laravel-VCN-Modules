<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name('home');

// مؤقت: بيثبت إن الـ routes اللي جوه الوحدات بتتسجّل تلقائيًا
Route::get('/_health', fn () => response()->json([
    'status' => 'ok',
    'module' => 'Core',
]));