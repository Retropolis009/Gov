# Gov — Town Municipal Corporation Gulberg

A one-to-one rebuild of the frontend of [tmcgulberg.com](https://tmcgulberg.com/) on the
requested stack, with **all images and videos intentionally left blank**.

## Tech stack

| Layer | Technology |
| --- | --- |
| Server logic (site, admin panel, complaint handling) | **PHP 8.3** — Laravel 11 |
| Database (tables, filters, search) | **SQL** — MySQL 8 |
| Page structure | **HTML** — Blade templates |
| Colours, layout, mobile, Urdu RTL | **CSS** — Tailwind CSS v4 |
| Interactions (mobile menu, filter forms) | **JavaScript** — Alpine.js, built with **Vite** |
| Deploy commands over SSH | **Bash** — `deploy.sh` (`composer`, `php artisan`, `npm`) |

## Pages (mirroring the live site)

- `/` — homepage: hero + search, category chips, Gulberg 360 banner, stats,
  officials, latest updates, flagship projects, departments, union committees,
  videos, gallery, Town Info / Contact, promo cards
- `/gulberg360` — searchable archive with UC / block / department / year / month
  filters and pagination (`?g3_q=`-style query strings)
- `/category/{slug}` — department archive with UC & block filters
- `/{slug}` — single update: Urdu body first (RTL, Nastaliq), then English,
  then the blank photo grid
- `/complaint` & `/complaint-centre` — new complaint form (name, mobile, problem
  type, block, UC, address, description, optional photo ≤ 8 MB) and
  ticket + mobile status lookup
- `/advance-search` — keyword, UC, block, department, date-range search
- `/gallery` — photo grid with lightbox (media blank)
- `/federal-b-area-block-map` — block map page (map embed blank)
- `/admin` — staff panel: dashboard, updates CRUD, complaint inbox with status
  workflow, departments management

Every image, video and map embed is rendered as a neutral blank placeholder
(`.blank-media` in `resources/css/app.css`) — no external media is loaded.

## Local setup

```bash
# 1. PHP dependencies (requires PHP 8.3 + Composer on your machine)
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate
# edit .env → DB_DATABASE, DB_USERNAME, DB_PASSWORD (MySQL)

# 3. Database: tables + sample data (departments, UCs, updates, complaints)
php artisan migrate --seed

# 4. Frontend (Tailwind v4 + Alpine + Vite)
npm install
npm run build          # or: npm run dev

php artisan serve
```

Default admin panel account (change it in `.env` before seeding):

- URL: `/admin/login`
- Email: `admin@tmcgulberg.com`
- Password: `password`

## Database schema

- `users` — admin panel accounts
- `categories` — the 12 departments (roads, water & sewerage, …) with Urdu names
- `union_committees` — UC 1–8 with chairman / vice chairman
- `updates` — every published update: Urdu + English title/excerpt/body,
  department FK, block number, photo count, status, published date
- `update_union_committee` — many-to-many update ↔ UC tagging
- `complaints` — ticket number (`TMC-26-00001`), complainant, problem type,
  block, UC, address, description, photo path, status
  (`new → in_progress → resolved / closed`), internal notes
- `sessions`, `cache`, `jobs` — Laravel infrastructure (database drivers)

## Deploy over SSH

```bash
./deploy.sh deploy@server.example.com /var/www/tmcgulberg
```

The script pulls `main`, runs `composer install --no-dev`, `npm ci && npm run
build`, `php artisan migrate --force`, links storage and refreshes
config/route/view caches. See `deploy.sh` for the exact commands.

## Notes

- The sandbox used to build this repo cannot reach the live site's HTML/CSS or
  run PHP, so the frontend was reconstructed from the site's full page content
  (structure, copy, links) and verified with a production Vite/Tailwind build
  (`npm run build`). Run `composer install && php artisan migrate --seed`
  locally to see it live.
- Urdu text is set `dir="rtl"` with the Noto Nastaliq Urdu webfont and falls
  back to system Urdu fonts offline.
