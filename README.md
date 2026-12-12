# Portfolio — single-language site on Igniter CMS (CodeIgniter 4 + PostgreSQL)

Server-rendered personal portfolio. No build step, no Node.js on the server —
the public landing (`/`, `/projects`, `/about`, `/blog`, `/contact`) is served
by `SiteController` straight from the CMS database.

## Requirements

- PHP 8.1+ with `pgsql`, `intl`, `mbstring`
- PostgreSQL 12+
- Apache with mod_rewrite (cPanel shared hosting friendly)

## Local dev

```bash
composer install
cp env .env            # set database.default.* to your Postgres + app.baseURL
php spark migrate
php spark db:seed PortfolioSeeder
PHP_CLI_SERVER_WORKERS=8 php -S 127.0.0.1:8080 dev-router.php
```

Admin: `http://127.0.0.1:8080/sign-in` (change the default admin password
after first login).

## Content

- **Portfolio CRUD** (admin): skills, projects, experiences, testimonials
- **CMS → Blogs**: posts shown on `/blog`
- **CMS → Data Groups**: `site-settings` (name, role, email, socials) and
  `homepage` (hero, CTA, stats) texts
- Public pages are page-cached for 5 minutes; the cache auto-clears on every
  content save, so admin edits show instantly.

## Deploy (cPanel, no SSH build step)

1. Upload everything **except** `.git/`, `.env`, `vendor/` — then upload `vendor/`
   as built locally (or zip the whole project including `vendor/`).
2. Create `.env` from `env` with production `baseURL`, database credentials,
   `CI_ENVIRONMENT = production`.
3. Import the database (or run `php spark migrate` + seed), ensure
   `writable/` is writable.

Never commit `.env`, `*.sql` dumps, or deploy zips (see `.gitignore`).
