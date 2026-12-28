<?php

namespace App\Services;

use Codewithkyrian\Transformers\Transformers;

use function Codewithkyrian\Transformers\Pipelines\pipeline;

// Finds the help articles with the closest meaning (English, French, Spanish)
class EnhancedSearch
{
    private $model;

    private array $articles;

    // Load the model, and turn the 10 articles into numbers
    public function __construct()
    {
        ini_set('memory_limit', '1G');   // the model needs about 500 MB

        Transformers::setup()->setCacheDir(storage_path('app/models'))->apply();
        $this->model = pipeline('feature-extraction', 'Xenova/multilingual-e5-small');

        $this->articles = json_decode(file_get_contents(resource_path('help/articles.json')), true);

        foreach ($this->articles as $index => $article) {
        // turn each article into numbers, and keep them in the article
        // "passage:" = the text we search in, "query:" = the user's question
            $this->articles[$index]['numbers'] = $this->numbers('passage: '.$article['title'].'. '.$article['text']);
        }
    }

    // Give the articles, the closest one first
    public function search(string $question): array
    {
        $questionNumbers = $this->numbers('query: '.$question);
        $articles = $this->articles;

        foreach ($articles as $index => $article) {
            $articles[$index]['score'] = round($this->similarity($questionNumbers, $article['numbers']), 3);
            unset($articles[$index]['numbers']);   // the page does not need them
        }

        return collect($articles)->sortByDesc('score')->values()->all();
    }

    // A text becomes 384 numbers: two texts with a close meaning have close numbers
    private function numbers(string $text): array
    {
        return ($this->model)($text, pooling: 'mean')[0];
    }

    // Cosine similarity: the closer to 1, the closer the meaning
    private function similarity(array $a, array $b): float
    {
        $ab = $aa = $bb = 0;

        foreach ($a as $i => $number) {
            $ab += $number * $b[$i];
            $aa += $number * $number;
            $bb += $b[$i] * $b[$i];
        }

        return $ab / (sqrt($aa) * sqrt($bb));
    }
}