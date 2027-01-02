<p align="center">
  <img src="public/logo.png" width="96" alt="Logo" />
</p>

<h1 align="center">Travel AI Privacy Guard</h1>

<p align="center">Three small tools for a travel agency, made with Laravel 12 and Vue 3.</p>

| App | What it does | Result |
|---|---|---|
| **Redaction** | Hides personal data before the AI reads a message | 16 of 18 values hidden (final test) |
| **PdfCheck** | Says if a PDF has a passenger list, without saving the file | 8 of 8 PDFs right |
| **HelpSearch** | Finds the right help article for a question | 24 of 30 questions right (Enhanced) |

## Honest status

- This is my first Laravel project. **I chose to understand how Laravel works, more than to get the best possible result.**
- Same for the design: the normal one is simple, so I can explain it. The **Premium** one is an extra, to show how I work with AI.
- All 3 apps work, but they make mistakes. I list them below.
- The AI in Redaction is **fake**: it repeats the hidden message. No real AI is called.
- All the data is invented.

## Run it

You need **PHP 8.4.1+**, Composer, Node.js 20+ and npm.

```bash
git clone https://github.com/Maher-bouchrara/travel-ai-privacy-guard.git
cd travel-ai-privacy-guard
composer install
npm install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate:fresh --seed
npm run build
composer run dev
```

Open http://localhost:8000 and log in with a test user:

| Email | Password |
|---|---|
| alice@example.test | `test` |
| bob@example.test | `test` |

- Run the tests: `php artisan test` (after `npm run build`)
- On Windows, `composer install` can take 5 minutes.
- `migrate:fresh` deletes everything in the local database, then creates it again.
- On Windows, the `logs` program stops with a `pcntl` error. This is expected: the app still works.

<details>
<summary><b>Optional: turn on the Enhanced search (135 MB)</b></summary>

1. In `php.ini` (`php --ini` shows where it is), these 2 lines must be on, with no `;` before them:

```ini
extension=ffi
ffi.enable=true
```

2. Download the model from Hugging Face, then restart the app:

```bash
php -d memory_limit=1G vendor/bin/transformers download Xenova/multilingual-e5-small feature-extraction --cache-dir=storage/app/models
```

</details>

## 1. Redaction

**How:** rules (regex + the words nearby) replace each value with a tag, like `[EMAIL_1]`. The real values are encrypted in the database, and come back in the answer. If the app is not sure, it asks the user before sending.

| | Practice (20 messages) | Final (10 messages, run once) |
|---|---|---|
| Personal values hidden | 39 of 39 | 16 of 18 |
| Other values kept | 60 of 63 (asks about the other 3) | 32 of 32 |

Speed: about 1 ms per message. Memory: 24 MB for the whole script.

**Does not work yet**

- A phone just after a file word is kept: `Dossier Martin 0639981274`.
- 8 digits with no phone word before are kept: `Ana 25565854`.
- The same date written in two ways gets two tags.
- People's names are not hidden (not required). A name has no fixed shape, so a regex cannot find it. I would use a small AI model on our own server, for example GLiNER. My estimate, not measured: 0.5 to 1 GB of memory, 50 to 200 ms per message.

## 2. PdfCheck

**How:** it reads the text of each page, and counts the passport numbers and the birth dates. It returns only page numbers and a count, never the data. If a page is a scan, it says it cannot read it.

Speed: about 10 ms per PDF. I used the same 8 PDFs to build the rules, so other PDFs may do worse.

**Does not work yet**

- A list with only names is not found.
- In an old programme, the trip dates can look like birth dates.
- If a page has text **and** a photo of a list, it says "no list", because it cannot read photos.

## 3. HelpSearch

**How:** there are 2 versions, tested with 10 articles and 30 questions written before the search.

| Version | How it works | English | French | Spanish |
|---|---|---|---|---|
| **Simple** | Counts the same words. Small words (`can`, `my`) count 0.1 | 22 of 30 | - | - |
| **Enhanced** | Compares the meaning, with a small model on the computer | 24 of 30 | 20 of 30 | 22 of 30 |

My first Simple version gave 1 point to every word: 17 of 30. No question is sent outside.

**Does not work yet**

- Simple does not know synonyms: "Where can I register?" does not find "Create an account". Enhanced does.
- Enhanced takes about 3 seconds and 500 MB of memory, because it loads the model each time.
- I compared 3 models with these same questions, so other questions may do worse.

## How I worked with AI

**The 3 apps and the normal design:** an AI tool helped me write the code and the test data. I read and tested each part before adding it, and I can explain it.

**The Premium design (button at the top right):** 100% made by the AI tool. I guided it and made the choices. I tested it by hand, and the tests do not cover it. It is in one folder, `resources/js/premium-design`, and the PHP code did not change.

| I used | For |
|---|---|
| `impeccable` (a design skill) | Rules for a clean design that does not look "made by AI" |
| `motion-v` (Vue package) | The animations |
| An image model (Higgsfield) | The island on the login page |

## What I would do next

- **Birth date or trip date?** With no known word nearby, I only look at the year, which is a guess. Better: read the whole sentence, or compare with the real bookings.
- **Compare words by meaning**, so "ring her" works like "call her" without a longer list.
- **Use a score** instead of yes or no: high = hide, low = keep, middle = ask the user.

## Packages I added

`smalot/pdfparser` (reads PDFs), `codewithkyrian/transformers` (Enhanced search), `motion-v` (Premium animations).
The project started from the Laravel + Vue starter kit.
