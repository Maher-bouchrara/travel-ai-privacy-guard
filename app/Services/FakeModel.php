<?php

namespace App\Services;

class FakeModel
{
    public function answer(string $hiddenText)
    {
        $answer = 'Here is your message: '.$hiddenText;
        // Cuts the text into pieces of 5 characters
        foreach (mb_str_split($answer, 5) as $piece) { 
            yield $piece;
        }
    }
}