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
