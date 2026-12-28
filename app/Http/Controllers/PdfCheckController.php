<?php

namespace App\Http\Controllers;

use App\Services\PdfChecker;   // counts the people in a PDF
use Illuminate\Http\Request;
use Inertia\Inertia;
use Throwable;                 // any kind of error

// Handles /pdf-check. Nothing is saved: PHP deletes the uploaded file by itself
class PdfCheckController extends Controller
{
    // GET /pdf-check : show the empty page
    public function index()
    {
        return Inertia::render('pdf-check/Index');
    }

    // POST /pdf-check : check the PDF and show the result
    public function check(Request $request, PdfChecker $checker)
    {
        // the file is required, must be a PDF, 2 MB maximum
        $request->validate(['pdf' => 'required|file|mimes:pdf|max:2048']);

        // broken or locked PDF: say it, never "safe"
        try {
            $result = $checker->check($request->file('pdf')->path());
        } catch (Throwable $error) {
            return back()->withErrors(['pdf' => 'Could not check this file: it is broken or locked.']);
        }

        // $result has only numbers: people, pages, unreadable
        return Inertia::render('pdf-check/Index', ['result' => $result]);
    }
}