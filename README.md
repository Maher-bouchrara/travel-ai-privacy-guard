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

## What I would do next

### Redaction

- **Compare words by meaning, not only by spelling.** Today, a word near a value must be in the
  dictionary (`config/context_words.php`). A small multilingual embedding model, running locally,
  could turn the words into vectors and measure the distance to each topic, so "ring her at" would
  be close to "call her at" without adding "ring" to the list. It would cost more memory and time per
  message, so I would keep the dictionary first and use the model only when no word is known.
- **Use a score instead of yes or no.** Each value would get a score (how clear its shape is, plus
  what the words around it say). High: hide. Low: keep. In the middle: ask the user.
- **Add a small local AI model** (for example GLiNER) to find people's names and to tell a birth date
  from a trip date when no known word is near. I have not tested it.
