---
name: testing-patterns-bukutamu
description: >-
  Testing patterns for the Buku Tamu Digital project (Laravel 12 + PHPUnit/Pest with
  SQLite in-memory). Use when writing, running, or validating feature/unit tests.
---

# Testing Patterns — Buku Tamu Digital

## Environment
- `phpunit.xml`: DB_CONNECTION=sqlite, DB_DATABASE=:memory:, CACHE_STORE=array, SESSION_DRIVER=array, QUEUE_CONNECTION=sync, MAIL_MAILER=array.
- All database-mutating tests MUST use isolated SQLite/test DB. Never point at Aiven/production.

## Test Types
- Feature tests: `tests/Feature/` (Auth, Kiosk, Gate, Visit, Report, WhatsApp, DataManagement, etc.).
- Unit tests: `tests/Unit/` (e.g., PhotoService).

## Rules
- After implementing a change: run smallest targeted validation that proves the change (expand only if risk requires); do not re-run builds/tests without new edits.
- Distinguish PASS / FAIL / BLOCKED / NOT TESTED / STATIC AUDIT / MANUAL GUIDE / REPORTED.
- Never claim browser/QA PASS from source review or user report without evidence.
- For UI/JS changes: `php artisan view:cache`, `npm run build`, `git diff --check` typically relevant.

## Reporting
- Report files changed, tests passed/failed, reasons, and commit/push/deploy status based on latest evidence.
