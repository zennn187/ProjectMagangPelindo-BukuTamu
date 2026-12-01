# AGENTS.md — Buku Tamu Digital (Pelindo Regional 1 Dumai)

## 1. Project Identity & Stack (VERIFIED)
- **Laravel 12** + **PHP 8.2**, MySQL Aiven (prod), **SQLite :memory:** (test)
- **Blade** + **Vite 7** + **Tailwind 3** + **Alpine 3**
- Dependencies: `maatwebsite/excel ^3.1`, `simplesoftwareio/simple-qrcode ^4.2`, `animejs ^4.5.0`, `lenis ^1.3.26`, `axios ^1.11.0`
- **Axios TIDAK** masuk global `app.js`; hanya di `resources/js/bootstrap.js`
- **Foto disimpan** di MySQL `visit_photos` (LONGBLOB/TEXT), bukan filesystem Vercel ephemeral

## 2. Non-Negotiable Rules (MUST FOLLOW)
### Architecture
- Keep **Blade/Vite**; NO React/Shadcn migration without explicit decision.
- Charts stay **SVG/Blade** (active week only on initial HTML).
- Photos in `visit_photos`; daftar hindari eager-load BLOB massal — gunakan flag keberadaan + endpoint privat.
- Status mutations **ONLY** via `VisitStatusService` (transaction + `lockForUpdate` + `VisitStatusHistory`).
- `GateLog` dan `visit_status_histories` **pisah**; both wajib ada.
- **Visual identity Pelindo**: `bank-*` tokens, Figtree, dark mode netral, reduced motion. **JANGAN** ubah warna/tema status pelangi, gradient/animasi berlebihan, emoji dekoratif.

### Security & Data
- **PII** (identitas, telepon, foto, QR/token, backup) → **TIDAK PERNAH** di logs, Git, public cache, docs.
- Private photo endpoint: `Cache-Control: private, max-age=3600, immutable` (review privacy jika relevan).
- Vercel security headers: **NOT TESTED** runtime; tetap patuhi konfigurasi `vercel.json` (nosniff, frame-deny, HSTS, referrer, permissions).
- **No production DB access**, no migration/deploy/commit/push tanpa instruksi eksplisit dari user.
- Test mutating data **HANYA** pada SQLite/test DB terisolasi (phpunit.xml confirmed).

### Testing & Validation
- Distinguish: **PASS** / **FAIL** / **BLOCKED** / **NOT TESTED** / **STATIC AUDIT** / **MANUAL GUIDE** / **REPORTED**.
- **Jangan** klaim browser/Lighthouse/runtime PASS dari source audit atau user report tanpa evidence.
- Setelah edit diotorisasi: jalankan validasi relevan, tinjau full diff, lapor file/hasil/limitasi/status commit/push/deploy faktual.

## 3. Agent Workflow (Antigravity Bootstrap + Master Memory §20)
1. Baca **MASTER_PROJECT_MEMORY.md** terlebih dahulu.
2. Baca laporan terlampir & handoff sebagai konteks.
3. `git status --short`, `git status -sb`, `git log -5 --oneline`, `git diff`, `git diff --cached`, cek untracked. **Jangan** membuang/user work.
4. Peta: **route → middleware/auth → controller/request → service/model/schema → Blade/JS** sebelum kesimpulan akar masalah.
5. Code/schema/Git/test output/config → **truth**; reports bisa stale.
6. **Scope sempit**. No architecture migration, redesign, business logic changes, dep additions, production DB, retention deletion, backup restore, commit/push/deploy tanpa auth eksplisit.
7. **Jangan** tempatkan credentials/secrets/PII/QR/photos di source/logs/docs.
8. Pelindungi visual Pelindo & warna status netral. Hormati keyboard, dark theme, reduced motion.
9. Update docs setelah work signifikan dengan date/checkpoint/confidence label; jangan tulis ulang history.

## 4. Token Efficiency & Minimal Implementation (Ponytail `.agents/rules/ponytail.md`)
- Urutan keputusan: **dibutuhkan? → sudah ada di code → built-in → deps yang ada → lebih sederhana?**
- Context: **re-use** findings sesi terkait; baca hanya file yang terkait; expand hanya buat callers/deps/impact.
- Execution: **batch reads**; validasi terkecil yang terbukti (expand hanya jika risk membutuhkan); **jangan** re-run build/tests tanpa edit baru.
- Output: **koncise, faktual, langsung**; pisah verified/assumed/risk/untested.

## 5. Key Code Map (Handoff §109 + Audit)
- **Routes**: `routes/web.php`, `routes/auth.php`
- **Controllers**: Kiosk, Gate, Visit, Admin/* (Report, GateReport, DataManagement, VisitStatusHistory)
- **Services**: VisitStatusService, PhotoService, VisitBackupService, WhatsAppService
- **Views**: kiosk/, gate/, reception/, admin/, components/ (skeleton, splash, charts)
- **Layout**: `layouts/operator.blade.php` (sidebar role-based)
- **Middleware**: `EnsureUserRole` (alias `role`), `SecurityHeaders`
- **Tests**: `tests/Feature/*`, `tests/Unit/*` (Pest/PHPUnit, sqlite :memory:)

## 6. Known Issues / Risks (Master §17, §21)
- Dashboard "Detail & proses" + missing Gate rows — root cause **UNVERIFIED**.
- Password change UX — local diff not validated (old/new cred behavior).
- Kiosk/Gate camera, QR CDN, scan idempotency, GateLog — **NOT TESTED** browser.
- Private photo cache 1hr browser-private — review jika perlu.
- Production migration state, Aiven plan, WhatsApp prod delivery — **UNKNOWN**.
- Uncommitted JS/Blade/controller/test/config — **inspect `git diff` first**.

## 7. Verification Checklist (sebelum apa pun diedit)
- [ ] `git status --short` + `git diff` reviewed
- [ ] Route → middleware → controller → service → model → view traced
- [ ] Tests target isolated SQLite (phpunit.xml confirmed)
- [ ] No PII/secrets di output/logs
- [ ] Design tokens (bank-*) dipakai, tidak hardcoded warna
- [ ] **TIDAK** commit/push/deploy tanpa instruksi eksplisit

---
*Auto-generated from audit 27 November 2026. Update setelah work signifikan dengan date/checkpoint label.*