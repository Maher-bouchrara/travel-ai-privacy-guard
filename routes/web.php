<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('redaction', function () {
    return Inertia::render('redaction/Index');
})->middleware(['auth', 'verified'])->name('redaction');

Route::get('pdf-check', function () {
    return Inertia::render('pdf-check/Index');
})->middleware(['auth', 'verified'])->name('pdf-check');

Route::get('help-search', function () {
    return Inertia::render('help-search/Index');
})->middleware(['auth', 'verified'])->name('help-search');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
