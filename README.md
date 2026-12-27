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

- The 2 leaks of the final test: a passport with spaces (`A 4071 8265`) and a US phone without `+1`.
- A phone just after a file word is kept: `Dossier Martin 0639981274`.
- 8 digits with no phone word before are kept: `Ana 25565854`.
- The same date written in two ways gets two placeholders.

**People's names** (not required, so not built). A name has no fixed shape, so a regex cannot find it.
I would run a small AI model on our own server (for example GLiNER), so the text never leaves it.
My estimate, not measured: 0.5 to 1 GB of memory and 50 to 200 ms per message.

## What I would do next

### Redaction

- **Birth date or trip date?** With no known word nearby, I only look at the year, which is a guess.
  Better: read the whole sentence, or compare with the client's real bookings.
- **Compare words by meaning** with a small local embedding model, so "ring her" works like "call her"
  without adding every word to the list.
- **Use a score** instead of yes or no: high = hide, low = keep, middle = ask the user.
