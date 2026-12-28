<?php

namespace App\Services;

use App\Models\Conversation;
use Exception;
use Illuminate\Support\Str;


// Hides personal data before the model sees it, and puts it back in the answer.
//
//   hide()    : "Write to ana@example.com"  ->  "Write to [EMAIL_1]"
//   restore() : "Write to [EMAIL_1]"        ->  "Write to ana@example.com"
//
// How hide() works, for each type of config/pii_patterns.php:
//   1. SHAPE    replace()      find the values with the regex
//   2. CONTEXT  topic()        read the words before the value
//   3. DECIDE   isPersonal()   hide it or keep it?
//   4. SAVE     placeholder()  put it in the vault and return [EMAIL_1]
class Redactor
{
    // The values we are not sure about: we will ask the user
    public array $unsure = [];
    
    // The values the user wants to keep
    public array $keep = [];


    // Hide all the personal data of a message
    public function hide(string $text, Conversation $conversation): string
    {
        // write all the accents the same way (some computers write "é" as "e" + "´")
        $text = normalizer_normalize($text);

        // one type at a time, in the order of the file
        foreach (config('pii_patterns') as $type => $pattern) {
            $text = $this->replace($type, $pattern, $text, $conversation);
        }

        return $text;
    }

    // Put the real values back in a text
    public function restore(string $text, Conversation $conversation): string
    {
        // will become: ['[EMAIL_1]' => 'ana@example.com', ...]
        $realValues = [];

        foreach ($conversation->vaultItems as $item) {
            $placeholder = '['.$item->type.'_'.$item->number.']';

            // $item->value is decrypted automatically by the model
            $realValues[$placeholder] = $item->value;
        }

        // replace every placeholder found in the text
        return strtr($text, $realValues);
    }

    // 1. SHAPE: find the values of ONE type, and hide or keep each one
    private function replace(string $type, string $pattern, string $text, Conversation $conversation): string
    {
        // $match[0] = the value found , since we give it the $pattern and it gets back the matches in $match
        $result = preg_replace_callback(
            $pattern,
            fn ($match) => $this->isPersonal($type, $match[0], $text)
                ? $this->placeholder($type, $match[0], $conversation)   // hide it
                : $match[0],                                            // keep it
            $text
        );

        // SECURITY: null = the search crashed. Stop, so the message is not sent
        if ($result === null) {
            throw new Exception('The search failed.');
        }

        return $result;
    }

    // 2. CONTEXT: which topic do the words before the value talk about?
    //    "Booking for Ana, call her at 0639981274"  ->  'PHONE'
    //    $size = how many words we read
    private function topic(string $value, string $text, int $size = 5): ?string
    {
        // text before the value:  "Booking for Ana, call her at "
        $before = Str::before($text, $value);

        // no conflict with another value: cut at the last stop sign  ->  " call her at "
        // stop signs: a digit, ] , ; a new line, or a dot + space + capital letter (new sentence)
        $before = preg_replace('/.*(\d|[\],;\n]|\.(?= \p{Lu}))/su', '', $before);

        // small letters, no accents:  "Móvil" -> "movil"
        $before = Str::lower(Str::ascii($before));

        // cut into words:  ['call', 'her', 'at']
        $words = preg_split('/[^a-z]+/', $before, -1, PREG_SPLIT_NO_EMPTY);

        // keep the last words, closest first:  ['at', 'her', 'call']
        $words = array_reverse(array_slice($words, -$size));

        // compare each word with the lists of config/context_words.php
        foreach ($words as $word) {
            foreach (config('context_words') as $topic => $list) {
                if (in_array($word, $list)) {
                    return $topic;   // the closest known word wins
                }
            }
        }

        return null;   // no known word
    }

    // 3. DECIDE: true = hide, false = keep
    private function isPersonal(string $type, string $value, string $text): bool
    {
        // the user said "keep"
        if (in_array($value, $this->keep, true)) {
            return false;
        }

        // a date has its own rule
        if ($type === 'BIRTHDATE') {
            return $this->isBirthDate($value, $text);
        }

        // only digits, it could be anything: hide only after its word ("DNI 12345678")
        if (in_array($type, ['DNI', 'PASSPORT']) && ! preg_match('/[a-z]/i', $value)) {
            return $this->topic($value, $text) === $type;
        }

        // 8 digits (25565854): could be anything, hide only after a phone word
        if ($type === 'PHONE' && strlen(str_replace(' ', '', $value)) === 8) {
            return $this->topic($value, $text) === 'PHONE';
        }

        // no space and no "+": hide, except just after a file word ("dossier 0619274835")
        // REFERENCE = the file words ("dossier", "booking") in config/context_words.php
        if (in_array($type, ['PASSPORT', 'PHONE']) && ctype_alnum($value)) {
            // file word just before the number: keep
            if ($this->topic($value, $text, 2) === 'REFERENCE') {
                return false;
            }
            // file word a bit further: not sure, so ask the user
            if ($this->topic($value, $text) === 'REFERENCE') {
                $this->unsure[] = $value;
            }
        }

        // the shape is clear (email, IBAN, +34 612 345 678...): hide
        return true;
    }

    // Birth date or trip date? true = birth date (hide), false = trip date (keep)
    private function isBirthDate(string $value, string $text): bool
    {
        // read the 2 words before the date
        $topic = $this->topic($value, $text, 2);

        // "née le 04/07/2011" -> hide
        if ($topic === 'BIRTH') {
            return true;
        }

        // "flew on 10/05/2023" -> keep
        if ($topic === 'TRIP') {
            return false;
        }

        // no known word: find the year (4 digits, or the last 2)
        preg_match('/\d{4}|\d{2}$/', $value, $match);
        $year = (int) $match[0];

        // 2 digits: 27 -> 2027, 74 -> 1974
        if ($year < 100) {
            $limit = now()->year - 2000 + 5;
            $year += $year > $limit ? 1900 : 2000;
        }

        // this year or last year: not sure, so ask the user, and hide it for now
        if ($year === now()->year || $year === now()->year - 1) {
            $this->unsure[] = $value;

            return true;
        }

        // older: hide. After this year: keep
        return $year < now()->year;
    }

    // 4. SAVE: give the placeholder of ONE value:  ana@example.com -> [EMAIL_1]
    private function placeholder(string $type, string $value, Conversation $conversation): string
    {
        // the values of this type already in the vault
        $items = $conversation->vaultItems()->where('type', $type)->get();

        // already known? use the same placeholder (Ana@... = ana@...)
        foreach ($items as $item) {
            if ($this->clean($type, $item->value) === $this->clean($type, $value)) {
                return '['.$type.'_'.$item->number.']';
            }
        }

        // new? take the next number and save it (encrypted by the model)
        $number = $items->count() + 1;
        $conversation->vaultItems()->create(['type' => $type, 'number' => $number, 'value' => $value]);

        return '['.$type.'_'.$number.']';
    }

    // Make 2 ways of writing the same value equal:  "12.345.678-Z" -> "12345678z"
    private function clean(string $type, string $value): string
    {
        $value = mb_strtolower($value);

        // email and date: dots and slashes matter (1/11/2011 is not 11/1/2011)
        if (in_array($type, ['EMAIL', 'BIRTHDATE'])) {
            return $value;
        }

        // the others: keep only letters and digits
        return preg_replace('/[^a-z0-9]/', '', $value);
    }
}
