# SiteForge AI – AI Builds My Website

SiteForge AI is a Laravel 12 MVP for building editable, source-aware business websites. The dashboard collects owner-provided business information and PDF/image sources, extracts selectable PDF text, can request Google Search grounded drafts from Gemini, stores business/source/section data in MySQL, and serves preview and published pages at `/site/{slug}`.

## Implemented workflow

1. Create a business profile with name, city, phone, description, website, social URLs and Google Business listing.
2. Upload up to eight PDF or image files (10 MB each). Files use Laravel's private `local` disk. Selectable PDF text is extracted with `smalot/pdfparser`; scanned PDFs do not receive OCR.
3. Generate a draft through the Gemini `generateContent` API with the `google_search` tool. The service filters sections to those that cite a returned Google grounding URL or clearly identify owner input, stores grounding URLs as sources, and records model-reported conflicts.
4. Edit, hide, or regenerate individual sections; add manually sourced sections; inspect a draft preview.
5. Confirm any model-reported conflicts and publish to the unique public `/site/{slug}` URL.

Generated views use Blade's escaped `{{ }}` output. The service prompt prohibits invented contact details, reviews, prices and hours; owners must still review the copy and the cited material. Source matching checks that a URL exists in Gemini grounding metadata. It does not prove that the page supports every associated sentence.

Two seeded concept demos are provided: IKOI Tokyo and Kora Bengaluru. They are independent showcase pages based on their cited public websites, not official websites, endorsements, or verified affiliations.

## Windows 11 setup

### Prerequisites

- PHP 8.4 x64 with `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `mysqli`, `openssl`, `pdo_mysql`, and `zip` extensions
- Composer 2
- MySQL 8.x
- Internet access for Composer, Tailwind CDN assets, and Gemini

The commands below match the current developer machine's PHP at `C:\php84\php.exe` and Composer PHAR at `C:\php\composer.phar`. Change those paths if your installations differ. The project directory is `C:\Users\prath\OneDrive\Desktop\SiteForge AI`.

### Install

Open PowerShell in the project directory. Create the database once from a MySQL client:

```sql
CREATE DATABASE siteforge_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Create `.env` only if the file does not already exist, then privately edit its database and Gemini settings. Do not replace an existing `.env`:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
notepad .env
```

Set `DB_DATABASE=siteforge_ai`, your MySQL username/password, and `GEMINI_API_KEY`. Keep credentials in `.env`; do not paste them into source control or support logs. Set `GEMINI_MODEL` to a model enabled for your account and Google Search grounding. Model access and grounding quotas depend on Google's current account and billing rules; test generation before a demo.

Then install dependencies and initialize only a fresh local database:

```powershell
$php = 'C:\php84\php.exe'
$composer = 'C:\php\composer.phar'
& $php $composer install
& $php artisan key:generate # run only if APP_KEY is blank in a newly created .env
& $php artisan migrate --seed
```

`migrate --seed` applies migrations and inserts/updates the two demo records. Do not use `migrate:fresh` on a database containing work: it drops tables and data.

Start the application:

```powershell
& 'C:\php84\php.exe' artisan serve --host 127.0.0.1 --port 8000
```

Open `http://127.0.0.1:8000`. The PHP built-in server is for local development only. Tailwind CSS is loaded from its CDN; this MVP does not include a Node/Vite package build.

### PHP TLS trust on Windows

If PHP cURL reports certificate error 60, configure PHP's `curl.cainfo` and `openssl.cafile` to point at a trusted PEM CA bundle. Do not disable certificate verification. The verified developer machine uses `C:\php84\extras\ssl\cacert.pem` from curl.se's CA extract.

## Verification

Composer metadata and platform checks:

```powershell
& 'C:\php84\php.exe' 'C:\php\composer.phar' validate --no-check-publish
& 'C:\php84\php.exe' 'C:\php\composer.phar' check-platform-reqs
```

The feature tests use an isolated in-memory SQLite database, not the configured MySQL database. The SQLite extensions are loaded for this process only:

```powershell
& 'C:\php84\php.exe' -d extension=php_pdo_sqlite.dll -d extension=php_sqlite3.dll vendor\bin\phpunit --testdox
```

Check the configured MySQL connection and migration status without resetting data:

```powershell
& 'C:\php84\php.exe' artisan migrate:status
& 'C:\php84\php.exe' artisan db:show
```

The live Gemini call is a separate, quota-consuming external check. Never paste the key into the command line; the service reads it from Laravel configuration.

## Security and scope

This is a local, single-owner MVP with no authentication, authorization, tenancy, rate limiting, malware scanning, OCR, or production deployment configuration. Uploaded documents remain in private Laravel storage. Do not expose the dashboard or use it for public production traffic until authentication, authorization, upload scanning, request throttles, backups, logging/monitoring and deployment hardening are added. External sources and user-entered content should be reviewed before publication.

Social profiles are not scraped; links are supplied manually. Gemini responses can report conflicts, and publication is blocked until those reported conflicts are confirmed, but missed conflicts remain possible.
