# Mini LMS (Laravel + Filament + Livewire)

Production-style Mini Learning Management System: Filament admin for content teams, public catalog and student experience powered by Livewire, Breeze authentication for students, and Pest tests.

## Requirements

- PHP **8.3+**
- Composer
- Node.js + npm (for Vite / Tailwind / Plyr)

## Setup

```bash
git clone <your-repo-url> mini-lms
cd mini-lms
composer install
cp .env.example .env
php artisan key:generate

# SQLite (default .env)
touch database/database.sqlite

php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Run tests (SQLite in-memory via `phpunit.xml`):

```bash
php artisan test
```

Format code:

```bash
./vendor/bin/pint
```

## Default credentials (after `db:seed`)


| Role                        | Email              | Password   |
| --------------------------- | ------------------ | ---------- |
| Filament admin              | `admin@admin.com`  | `password` |
| Sample student (documented) | `student@test.com` | `password` |


The seeder creates **19** random student accounts (plus the documented `student@test.com` account above), for **20** student users total, each with varied enrollments and lesson progress.

Admin panel URL: `**/admin`** (Filament). Student app: `**/courses**`, `**/courses/{slug}**`, mock enrollment checkout at `**/courses/{slug}/enroll**` (auth required: guests are sent to **login** or **register** first, then redirected here), lesson player at `**/courses/{slug}/lessons/{lesson-slug}**` (auth + enrollment required). Mock checkout uses a sample card number starting with **4242** (prefilled); no real payment.

When a student marks **every published lesson** in a course as complete, a **certificate** row is created and they can open it at `**/certificates/{uuid}**` (signed-in owner only), from the lesson page banner, course page, or **Dashboard → Certificates**.

## Environment

- `APP_URL` should match your local host when testing redirects and Filament assets.
- Default `DB_CONNECTION=sqlite` with `DB_DATABASE=/absolute/path/to/database/database.sqlite` works for local dev.

## Documentation

See [DECISIONS.md](DECISIONS.md) for trade-offs, Livewire boundaries, and schema notes.