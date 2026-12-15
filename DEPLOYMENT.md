# Deployment Guide

## Requirements
- PHP 8.2+ with extensions: mbstring, openssl, pdo_sqlite/pdo_mysql, curl, zip, bcmath, intl, gd, fileinfo
- Composer 2.x
- Node.js 20+ and npm
- Database: SQLite (dev) or MySQL/PostgreSQL (prod)
- Web server: Nginx/Apache with PHP-FPM

## Setup
1. `composer install --no-dev --optimize-autoloader`
2. `cp .env.example .env` and configure `APP_*`, `DB_*`, `MAIL_*`, `STRIPE_*`.
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `php artisan storage:link`
6. `npm ci && npm run build`
7. `php artisan optimize`

## Queue / Scheduler / Monitoring
- **Queue**: set `QUEUE_CONNECTION=database` or redis. Run worker: `php artisan queue:work --tries=3 --timeout=90`.
- **Scheduler**: add cron `* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1`.
- **Monitoring**: configure log channel (`stack`/daily), enable error tracking (Sentry/Bugsnag), monitor queue failures (`php artisan queue:failed`), and set up uptime/health checks on `/up`.

## Backups
- Back up database and `storage/app` regularly.
- Test restore procedure. For SQLite, copy `database/database.sqlite` while app is quiesced or use consistent snapshot.

## Security Checklist
- `APP_DEBUG=false`, strong `APP_KEY`, HTTPS enabled.
- Configure Stripe webhook secret and verify signatures.
- Enforce role/policy checks (already in codebase) and review tenant isolation before multi-tenant production.
- Set rate limits on auth and sensitive endpoints.
