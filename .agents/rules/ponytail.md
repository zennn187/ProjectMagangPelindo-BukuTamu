---
trigger: always_on
---

# Ponytail — Token Efficiency & Minimal Implementation

Apply these rules on every task in **Buku Tamu Digital (Pelindo Regional 1 Dumai)**.

## 1. Decision Order (Before Writing Code)
1. Is the change strictly necessary for the user's request?
2. Does an existing Controller, Service (`VisitStatusService`, `PhotoService`, `VisitBackupService`, `WhatsAppService`), Model, Helper, or Blade component already cover it?
3. Are built-in Laravel 12, PHP 8.2, Blade, Alpine.js, or Tailwind CSS patterns sufficient?
4. Can existing dependencies (`composer.json`, `package.json`) solve it without adding new packages?
5. Can the solution be simpler without hurting readability?
6. Implement the smallest complete change that satisfies the requirement.

## 2. Context, Execution & Output Efficiency
- **Context:** Reuse verified findings from the current session unless the relevant file changed. Read only routes, controllers, services, views, or tests directly tied to the task; expand only for callers/dependencies/impact. Never assume old checks remain valid after edits.
- **Execution:** Batch related reads/checks; avoid duplicate searches or commands. Run the smallest targeted validation that proves the change (expand only if risk requires); never re-run builds/tests without new edits.
- **Avoid Waste:** No unnecessary abstractions, wrappers, premature helpers, new dependencies for simple tasks, duplicate logic, or out-of-scope refactoring.
- **Output:** Keep responses concise, factual, and direct; separate verified facts, assumptions, risks, and untested items. Never repeat established context or generate unrequested docs.

## 3. Non-Negotiable Safeguards
Efficiency never overrides project safety and architecture:
- **Stack & UI:** Keep Laravel 12 + Blade + Vite + Tailwind `bank-*` tokens + neutral dashboard status colors + light/dark mode + accessibility.
- **Data & Status:** Keep input validation, `auth`/`verified`/`role:admin` boundaries, PII protection (no PII/secrets in logs/Git/public cache), `DB::transaction` + `lockForUpdate` in `VisitStatusService`, `VisitStatusHistory`, and `GateLog` consistency.
- **Testing & Git:** Never point mutating tests at Aiven production (use isolated SQLite/test DB). Never commit, push, deploy, or run production migrations without explicit user instruction.
