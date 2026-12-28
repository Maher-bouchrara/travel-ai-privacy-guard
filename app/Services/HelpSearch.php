<?php

namespace App\Services;

use Illuminate\Support\Str;

// Finds the help articles that answer a question (no AI)
class HelpSearch
{
    // Give the articles, the best one first
    public function search(string $question): array
    {
        $articles = json_decode(file_get_contents(resource_path('help/articles.json')), true);

        foreach ($articles as $index => $article) {
            $articleRoots = $this->roots($article['title'].' '.$article['text']);

            // score = how many times the roots of the question are in the article
            $articles[$index]['score'] = count(array_intersect($articleRoots, $this->roots($question)));
        }

        // keep the articles with at least 1 point, the highest score first
        return collect($articles)->where('score', '>', 0)->sortByDesc('score')->values()->all();
    }

    // "My bookings?" gives ['my', 'book']
    private function roots(string $text): array
    {
        // remove the accents (é -> e), then cut the text into words, in lowercase
        preg_match_all('/[a-z0-9]+/', strtolower(Str::ascii($text)), $words);

        // remove the ending of each word, but keep at least 3 letters: payment -> pay
        return preg_replace('/(?<=\w{3})(ments?|ings?|ers?|ed|es|e|s)$/', '', $words[0]);
    }
}
