<?php

namespace App\Http\Controllers;

use App\Services\EnhancedSearch;   // version 2: compares the meaning
use App\Services\HelpSearch;       // version 1: counts the words
use Illuminate\Http\Request;
use Inertia\Inertia;

// Handles /help-search
class HelpSearchController extends Controller
{
    // GET /help-search : show the page, and the articles found if there is a question
    public function index(Request $request)
    {
        $question = $request->input('question') ?? '';   // no question yet: empty text

        // no question: no search
        $articles = $question === '' ? [] : $this->version($request)->search($question);

        return Inertia::render('help-search/Index', [
            'version' => $request->input('version', 'simple'),
            'question' => $question,
            'articles' => array_slice($articles, 0, 3),   // only the 3 best
        ]);
    }

    // GET /help-search/run : run the 30 questions
    public function run(Request $request)
    {
        $search = $this->version($request);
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
            'version' => $request->input('version', 'simple'),
            'total' => count($questions),
            'wrong' => $wrong,
        ]);
    }

    // The version chosen on the page: ?version=simple or ?version=enhanced
    private function version(Request $request): HelpSearch|EnhancedSearch
    {
        return $request->input('version') === 'enhanced' ? new EnhancedSearch : new HelpSearch;
    }
}