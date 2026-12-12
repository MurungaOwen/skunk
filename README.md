# E-Learning SaaS (Laravel + Filament)

A Coursera-inspired e-learning platform with public catalog, enrollments, lesson progress tracking, and a polished Filament admin. Includes seeded demo content, responsive Blade/Tailwind UI, and screenshot/UAT scripts.

## Features
- Public course catalog with hero gradient, Figtree font, and course details pages
- Auth (Laravel Breeze) with email verification flows and profile management
- Enrollment and progress tracking per lesson
- Filament admin (users, courses, modules, lessons, enrollments, progress) with charts and widgets
- Seeded demo data and bundled Filament assets for offline/tunneled environments
- UAT and screenshot scripts for quick QA

## Tech Stack
- Laravel 13.x, PHP 8.3+ (platform.php 8.3.0)
- Filament 3.x admin
- Tailwind via CDN, Alpine via Vite, Livewire
- SQLite database stored at `database/database.sqlite`

## Local setup
```bash
# Install dependencies
composer install
npm install

# Copy environment
cp .env.example .env
php artisan key:generate

# SQLite database
mkdir -p database
: > database/database.sqlite
php artisan migrate --seed

# Run dev servers
php artisan serve --host 0.0.0.0 --port 8000
npm run dev
```

APP_URL should remain `http://localhost:8000` locally. The app derives its root URL from forwarded headers when behind a proxy/tunnel.

## Admin access
- Admin panel: `/admin`
- Default admin user: email `admin@example.com`, password `password`

## Tests & QA
```bash
# Feature tests
php artisan test

# Screenshot & UAT (Chromium required, DISPLAY=:99 in this workspace)
node tests/screenshots.js
node tests/uat.js
```

## Deployment / proxy notes
- `bootstrap/app.php` trusts all proxies.
- `App\Providers\AppServiceProvider` parses `Forwarded` / `X-Forwarded-*` to set the root URL (including ports) and force HTTPS when appropriate.
- Use relative URLs (`route(..., absolute: false)`) to avoid localhost leaks over tunnels.

## Repository history
This branch rebases the original `skunk` scaffold (Python tooling) onto the Laravel e-learning app. The `.gitignore` retains relevant Python patterns alongside Laravel ignores.
