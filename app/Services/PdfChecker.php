<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

// Looks for a passenger list in a PDF.
// It only returns page numbers and a count, never the data of the people.
class PdfChecker
{
    public function check(string $path): array
    {
        $people = 0;        // how many people in the file
        $pages = [];        // page number => how many people on it
        $unreadable = [];   // the pages we cannot read (scans)

        foreach ((new Parser)->parseFile($path)->getPages() as $index => $page) {
            $text = mb_scrub($page->getText());   // mb_scrub = remove broken characters

            // read the page a second way: a list of small texts, like ['Ana Ruiz', 'PAA123456']
            $pieces = $page->getTextArray();

            // implode = join the list into one text, with a new line between each piece
            $pieces = mb_scrub(implode("\n", $pieces));

            // count in both texts, and keep the higher number
            $count = max($this->countPeople($text), $this->countPeople($pieces));

            // almost no text: it's a scan
            if (mb_strlen(trim($text)) < 30) {
                $unreadable[] = $index + 1;
            }

            if ($count > 0) {
                $people += $count;
                $pages[$index + 1] = $count;
            }
        }

        return ['people' => $people, 'pages' => $pages, 'unreadable' => $unreadable];
    }

    // One person = one passport number or one birth date
    private function countPeople(string $text): int
    {
        // write all the accents the same way (some computers write "é" as "e" + "´")
        $text = normalizer_normalize($text);

        // implode = join all the reference words: "booking|ticket|..." (| means "or")
        $words = implode('|', config('context_words.REFERENCE'));

        // remove the file numbers: "booking reference 80473621" is not a passport
        $text = preg_replace("/\b($words)\b( number| no)?[^\w\n]{0,3}\S*\d\S*/i", '', $text);

        // count the passport numbers, only if the page talks about passports
        $passports = 0;
        if (preg_match('/passe?port|pasaporte/i', $text)) {
            $passports = preg_match_all(config('pii_patterns.PASSPORT'), $text);
        }

        // find all the dates: the matches are stored in $dates[0]
        preg_match_all(config('pii_patterns.BIRTHDATE'), $text, $dates);

        // keep only the dates before this year (birth dates), and count them
        $births = count(array_filter($dates[0], fn ($date) => $this->year($date) < now()->year));

        // only one old date, and no birth word: it's the opening of a museum, not a person
        if ($births === 1 && ! preg_match('/birth|born|dob|naci|naiss|née?\b/iu', $text)) {
            $births = 0;
        }

        // 3 passports + 3 birth dates = 3 people, not 6
        return max($passports, $births);
    }

    // Get the year of a date: "21/11/1986" gives 1986, "17MAR59" gives 1959
    private function year(string $date): int
    {
        preg_match('/\d{4}|\d{2}$/', $date, $match);
        $year = (int) $match[0];

        // only 2 digits: nobody books more than 5 years ahead, so in 2026: 31 is 2031, but 32 is 1932
        if ($year < 100) {
            $limit = now()->year - 2000 + 5;
            $year += $year > $limit ? 1900 : 2000;
        }

        return $year;
    }
}
