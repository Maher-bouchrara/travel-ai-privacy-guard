<?php

namespace App\Http\Controllers;

use App\Services\HelpSearch;   // finds the articles
use Illuminate\Http\Request;
use Inertia\Inertia;

// Handles /help-search
class HelpSearchController extends Controller
{
    // GET /help-search : show the page, and the articles found if there is a question
    public function index(Request $request, HelpSearch $search)
    {
        $question = $request->input('question') ?? '';   // no question yet: empty text

        return Inertia::render('help-search/Index', [
            'question' => $question,
            'articles' => array_slice($search->search($question), 0, 3),   // only the 3 best
        ]);
    }

    // GET /help-search/run : run the 30 questions
    public function run(HelpSearch $search)
    {
        $questions = json_decode(file_get_contents(resource_path('help/questions.json')), true);
        $wrong = [];

        foreach ($questions as $question) {
            // the first article found ("?? null" = nothing was found)
            $first = $search->search($question['question'])[0] ?? null;

            // not the right article: keep it for the list
            if (($first['id'] ?? null) !== $question['article']) {
                $wrong[] = [...$question, 'found' => $first['id'] ?? null];
            }
        }

        return Inertia::render('help-search/Index', [
            'total' => count($questions),
            'wrong' => $wrong,
        ]);
    }
}