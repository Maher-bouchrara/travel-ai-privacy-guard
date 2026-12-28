# Travel AI Privacy Guard

Three small apps in one Laravel 12 + Vue 3 project:

| App | URL |
|---|---|
| Redaction | `/redaction` |
| PdfCheck | `/pdf-check` |
| HelpSearch | `/help-search` |

## You need

- PHP 8.2+ and Composer
- Node.js 20+ and npm

## Setup (first time only)

```bash
git clone https://github.com/Maher-bouchrara/travel-ai-privacy-guard.git
cd travel-ai-privacy-guard
composer install
npm install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate:fresh --seed
```

`migrate:fresh` deletes everything in the local database, then recreates it with the test users.

## Run

```bash
composer run dev
```

Open http://localhost:8000 and log in with a test user.

On Windows, the `logs` program stops with a `pcntl` error. This is expected: the app still works.

## Test users (local only)

| Email | Password |
|---|---|
| alice@example.test | `test` |
| bob@example.test | `test` |

## Tests

```bash
php artisan test
```

## Results: Redaction

I built the rules with 20 practice messages, then ran 10 other messages once, at the end.
An AI tool wrote all 30, with invented data.

| | Practice (20) | Final (10) |
|---|---|---|
| Personal values hidden | 39 of 39 | 16 of 18 |
| Other values kept | 60 of 63 (asks about the other 3) | 32 of 32 |

Speed: about 1 ms per message. Memory: 24 MB for the whole script.

**What does not work yet**

- A phone just after a file word is kept: `Dossier Martin 0639981274`.
- 8 digits with no phone word before are kept: `Ana 25565854`.
- The same date written in two ways gets two placeholders.

**People's names** (not required, so not built). A name has no fixed shape, so a regex cannot find it.
I would run a small AI model on our own server (for example GLiNER), so the text never leaves it.
My estimate, not measured: 0.5 to 1 GB of memory and 50 to 200 ms per message.

## Results: PdfCheck

**8 of 8 test PDFs give the right answer.** I also used them to build the rules, so other PDFs may do worse.
Speed: about 10 ms per PDF. Package: `smalot/pdfparser`, to read the text.

**What does not work yet**

- A list with only names is not found.
- In an old programme, the trip dates can look like birth dates.
- The app cannot read photos. If a page has text and a photo of a list, it says "no list".

## Results: HelpSearch

**Small words:** `a`, `the`, `to`, `is`, `do`, `can`, `should`, `I`, `my`, `you`, `how`, `what`...
(full list in `app/Services/HelpSearch.php`). They say nothing about the subject.

**Score:** each word of the question found in the article gives 1 point, or 0.1 for a small word.
Endings are removed first (`bookings` = `book`). The highest score is first.

Example: "How can I cancel my trip"

| Article | Real words | Small words | Score |
|---|---|---|---|
| Cancel a trip and get a refund | cancel x3, trip x2 | my | **5.1** |
| Change the dates of a trip | trip x4 | my, can | **4.2** |

**Right article first:** 17 of 30 when all words gave 1 point, **22 of 30** with small words at 0.1.

**What does not work yet:** synonyms. "Where can I register?" does not find "Create an account".

## What I would do next

### Redaction

- **Birth date or trip date?** With no known word nearby, I only look at the year, which is a guess.
  Better: read the whole sentence, or compare with the client's real bookings.
- **Compare words by meaning** with a small local embedding model, so "ring her" works like "call her"
  without adding every word to the list.
- **Use a score** instead of yes or no: high = hide, low = keep, middle = ask the user.

## How I worked

I used an AI tool to help me write the code and the test data.
I read and tested each part before adding it, and I can explain it.
