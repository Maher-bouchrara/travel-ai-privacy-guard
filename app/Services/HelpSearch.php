<?php

namespace App\Services;

use Illuminate\Support\Str;

// Finds the help articles that answer a question (no AI)
class HelpSearch
{
    // words that say nothing about the subject
    private const SMALL_WORDS = 'a an the and or but if not of to in on at for from with by is are was be do does did
        have has can could will would should i me my you your we us our it this that there what which who when where why how';

    // Give the articles, the best one first
    public function search(string $question): array
    {
        $articles = json_decode(file_get_contents(resource_path('help/articles.json')), true);

        foreach ($articles as $index => $article) {
            $articleRoots = $this->roots($article['title'].' '.$article['text']);

            // the roots of the question found in the article, and the small words among them
            $found = array_intersect($articleRoots, $this->roots($question));
            $small = array_intersect($found, $this->roots(self::SMALL_WORDS));

            // a real word = 1 point, a small word = 0.1 point
            $articles[$index]['score'] = round(count($found) - count($small) * 0.9, 1);
        }

        // keep the articles with a score, the highest first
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
