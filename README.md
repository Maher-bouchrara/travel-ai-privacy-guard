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

- **Birth date or trip date?** With no known word nearby, I only look at the year, which is a guess.
  Better: read the whole sentence, or compare with the client's real bookings.
- **Compare words by meaning** with a small local embedding model, so "ring her" works like "call her"
  without adding every word to the list.
- **Use a score** instead of yes or no: high = hide, low = keep, middle = ask the user.
- **Find people's names** with a small local AI model (for example GLiNER, not tested yet).
