<?php

use App\Http\Controllers\HelpSearchController;
use App\Http\Controllers\PdfCheckController;
use App\Http\Controllers\RedactionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// HOW A ROUTE WORKS
// Route::get(url, action)  = answers when the browser READS a page
// Route::post(url, action) = answers when the browser SENDS data
//
//   url    : the address, for example 'redaction' = /redaction
//   action : [the class, 'the function'] to run
//            Laravel creates the class and calls the function,
//            and gives it $request automatically
//
// ->middleware([...]) : checks done BEFORE the function (logged in + email verified)
// ->name('...')       : nickname of the route, used by route('...') and to_route('...')

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// --- Redaction (logged-in users only) ---

// show my conversations
Route::get('redaction', [RedactionController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('redaction');

// create a new conversation
Route::post('redaction', [RedactionController::class, 'store'])
    ->middleware(['auth', 'verified'])->name('redaction.store');

// open one conversation, for example /redaction/5
Route::get('redaction/{conversation}', [RedactionController::class, 'show'])
    ->middleware(['auth', 'verified'])->name('redaction.show');
    
// send a message in a conversation
Route::post('redaction/{conversation}', [RedactionController::class, 'send'])
    ->middleware(['auth', 'verified'])->name('redaction.send');

// delete a conversation
Route::delete('redaction/{conversation}', [RedactionController::class, 'destroy'])
    ->middleware(['auth', 'verified'])->name('redaction.destroy');

    
// --- PdfCheck (logged-in users only) ---

// show the page
Route::get('pdf-check', [PdfCheckController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('pdf-check');

// check a PDF
Route::post('pdf-check', [PdfCheckController::class, 'check'])
    ->middleware(['auth', 'verified'])->name('pdf-check.check');

// --- HelpSearch (logged-in users only) ---

// show the page, and search
Route::get('help-search', [HelpSearchController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('help-search');

// run the 30 questions
Route::get('help-search/run', [HelpSearchController::class, 'run'])
    ->middleware(['auth', 'verified'])->name('help-search.run');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
