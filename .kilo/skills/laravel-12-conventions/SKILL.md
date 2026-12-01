---
name: laravel-12-conventions
description: >-
  Laravel 12 and PHP 8.2 conventions for the Buku Tamu Digital project.
  Use when implementing or reviewing backend code: routes, middleware, controllers,
  Eloquent models, services, Blade views, migrations, or status flows.
---

# Laravel 12 Conventions — Buku Tamu Digital

## Stack
- PHP 8.2, Laravel 12, Eloquent.
- MySQL Aiven (production target), SQLite :memory: (tests).

## Architecture & Flow
- Map flow before editing: `routes/web.php` / `routes/auth.php` → middleware/auth → controller/request → service/model/schema → Blade/JS.
- Status mutations ONLY through `VisitStatusService` (transaction + `lockForUpdate` + `VisitStatusHistory`).
- `GateLog` and `visit_status_histories` are separate audit trails; both required.
- Photo storage in MySQL `visit_photos` (`contents` TEXT, LONGBLOB/TEXT semantics — check migration before assuming SQL type). Never use Vercel ephemeral filesystem for photos.
- Use `DB::transaction` + `lockForUpdate` in `VisitStatusService`; do not bypass with direct status update.

## Services
- `VisitStatusService`, `PhotoService`, `VisitBackupService`, `WhatsAppService` are the core services.
- Follow existing service patterns; smallest complete change that satisfies requirement; no premature abstraction.

## Data
- Never point tests/mutations at Aiven production. Isolated SQLite/test DB only.
- PII (identity, phone, photo, QR token, backup) must never be in logs/Git/public cache/docs.

## Validation
- `php -l`, Pint, `php artisan view:cache`, `npm run build`, targeted test.
- Distinguish PASS / FAIL / BLOCKED / NOT TESTED / STATIC AUDIT / MANUAL GUIDE / REPORTED.
- Do not claim browser/runtime success from source review alone.
