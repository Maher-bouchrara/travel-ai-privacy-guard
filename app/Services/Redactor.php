<?php

namespace App\Services;

use App\Models\Conversation;
use Exception;

// Hides personal data before the model, and puts it back after
class Redactor
{
    // "Write to ana@example.com"  ->  "Write to [EMAIL_1]"
    public function hide(string $text, Conversation $conversation): string
    {
        // SECURITY: no detection yet, so we refuse every message
        throw new Exception('Detection is not built yet.');
    }

    // "Write to [EMAIL_1]"  ->  "Write to ana@example.com"
    public function restore(string $text, Conversation $conversation): string
    {
        // will become: ['[EMAIL_1]' => 'ana@example.com', ...]
        $realValues = [];

        foreach ($conversation->vaultItems as $item) {
            // build the placeholder: [ + EMAIL + _ + 1 + ]
            $placeholder = '['.$item->type.'_'.$item->number.']';

            // $item->value is decrypted automatically by the cast
            $realValues[$placeholder] = $item->value;
        }

        // replace every placeholder found in the text
        return strtr($text, $realValues);
    }
}