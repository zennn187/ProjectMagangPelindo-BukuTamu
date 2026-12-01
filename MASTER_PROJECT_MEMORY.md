# Master Project Memory — Buku Tamu Digital Pelindo Regional 1 Dumai

> **Checkpoint rekonsiliasi: 27 November 2026 (Asia/Jakarta).** Dokumen ini adalah memory operasional untuk agent penerus. Label **VERIFIED** berarti diperiksa pada repository/checkpoint ini; **REPORTED** berarti dilaporkan pengguna atau dicatat laporan; **HISTORICAL** berarti benar pada checkpoint lama; **NOT TESTED**, **BLOCKED**, **STATIC AUDIT**, dan **MANUAL GUIDE** membedakan bukti dari asumsi. Status dapat berubah. Source code dan Git terkini tetap mengungguli catatan historis.

Dokumen lama [`HANDOFF-CODEX-ANTIGRAVITY.md`](HANDOFF-CODEX-ANTIGRAVITY.md) dipertahankan sebagai konteks historis; jangan menimpanya. Handoff tersebut terakhir menyatakan commit `026c170`, tetapi kondisi terkini berbeda seperti dicatat pada bagian 15. Dokumen ini dan [`ANTIGRAVITY_BOOTSTRAP.md`](ANTIGRAVITY_BOOTSTRAP.md) dibuat sebagai tambahan knowledge transfer.

## 1. Project Identity & Objectives

- **VERIFIED:** Aplikasi Buku Tamu Digital untuk operasional penerimaan dan pengelolaan kunjungan tamu PT Pelabuhan Indonesia (Persero) Regional 1 Dumai.
- Tujuan sistem: menerima pendaftaran tamu melalui Kiosk dan Gate, menerbitkan QR/pass, membantu petugas memproses kunjungan dan scan masuk/keluar, serta menyediakan dashboard, laporan, pengelolaan data dan audit.
- Bahasa antarmuka utama adalah Bahasa Indonesia. UX ditujukan untuk proses operasional cepat dan perangkat desktop maupun sentuh.
- **HISTORICAL / REPORTED:** Deployment target adalah Vercel dengan MySQL Aiven. Keberadaan konfigurasi target diverifikasi dalam repository; status deployment aktif dan kondisi database production pada tanggal checkpoint ini tidak diverifikasi.

## 2. Technology Stack & Dependencies

| Bagian | Teknologi | Status/bukti |
|---|---|---|
| Backend | PHP `^8.2`, Laravel `^12.0`, Eloquent | VERIFIED dari `composer.json` dan source |
| Database | MySQL sebagai target Aiven; SQLite in-memory untuk tes | MySQL target VERIFIED dari dokumen/config, bukan koneksi production; PHPUnit memakai isolasi SQLite pada validasi tercatat |
| UI server-rendered | Blade | VERIFIED dari `resources/views` dan Laravel routes |
| Styling/build | Tailwind CSS 3, Vite 7, PostCSS, Laravel Vite plugin | VERIFIED dari `package.json`, config dan laporan build |
| Interaksi | Alpine.js 3, vanilla JavaScript | VERIFIED dari dependency dan views |
| Fitur pendukung | Laravel Excel (`maatwebsite/excel`), Simple QrCode, Anime.js, Lenis | VERIFIED dari dependency dan penggunaan yang tercatat |
| HTTP client | Axios tercantum sebagai dependency; `resources/js/bootstrap.js` mengimpornya, tetapi entry global `resources/js/app.js` tidak mengimpor bootstrap | VERIFIED pada source saat checkpoint. Jangan hapus package sebelum audit pemakaian menyeluruh |
| QR scanner | `html5-qrcode` dimuat dari CDN pada flow scanner | STATIC AUDIT; ketersediaan CDN saat runtime belum diverifikasi |
| Deployment | Vercel config memakai `api/index.php`, runtime `vercel-php@0.7.3`; MySQL Aiven dituju melalui env | VERIFIED config; deployment dan koneksi production NOT TESTED |

Tidak ada setup React atau Shadcn UI yang teridentifikasi. Pertahankan Laravel Blade/Vite dan pola proyek; jangan mengganti arsitektur kecuali ada alasan teknis kuat dan instruksi/keputusan yang diperlukan.

## 3. System Architecture

- Request HTTP dipetakan pada `routes/web.php` dan `routes/auth.php`, masuk ke controller, menggunakan model/Eloquent dan service, lalu mengembalikan Blade atau JSON.
- Kiosk dan Gate form publik. Dashboard, scanner, data aktivitas, foto dan laporan Gate memerlukan autentikasi/verifikasi; route admin dibatasi `role:admin`. Verifikasi final tetap dilakukan pada middleware/route terkini sebelum perubahan akses.
- `VisitStatusService` menjadi jalur utama transisi status dan pencatatan riwayat untuk alur operator. Alur scan Gate juga harus mempertahankan konsistensi transisi, GateLog dan transaksi sebagaimana source aktual.
- Foto pengunjung disimpan pada tabel `visit_photos` dan diambil melalui endpoint privat. Migration mendefinisikan payload `contents` bertipe teks panjang dengan binary charset; istilah “BLOB” pada dokumen historis menggambarkan payload biner, jangan menyimpulkan tipe SQL literal tanpa memeriksa migration terkini.
- Vite memiliki entry `resources/css/app.css`, `resources/js/app.js`, dan `resources/js/badge.js`. Lenis di-load dinamis; Anime.js berada pada entry badge terpisah.

## 4. Project Directory Structure

| Direktori/file | Isi dan fungsi |
|---|---|
| `routes/` | Route web dan autentikasi, middleware, throttle |
| `app/Http/Controllers/` | Controller Kiosk, Gate, Visit, profil, autentikasi dan admin |
| `app/Http/Requests/` | Validasi request khusus; cek daftar aktual sebelum mengubah |
| `app/Models/` | `Visit`, `VisitPhoto`, `GateLog`, `Employee`, `User`, history, retention dan entitas lain |
| `app/Services/` | `PhotoService`, `VisitStatusService`, `VisitBackupService`, WhatsApp dan service domain |
| `app/Exports/` | Export Excel (`VisitsExport`) |
| `resources/views/kiosk/`, `gate/`, `reception/`, `admin/`, `auth/`, `profile/` | Halaman Blade tiap modul |
| `resources/views/components/` | Chart, splash, skeleton dan komponen antarmuka |
| `resources/css/`, `resources/js/` | Tailwind, tema, entry global dan badge |
| `database/migrations/` | Schema versi aplikasi; tidak membuktikan status migrasi database production |
| `tests/` | Feature/unit tests; tes database mengandalkan environment terisolasi |
| `public/build/` | Manifest dan aset hashed Vite hasil build |
| `api/index.php`, `vercel.json` | Bootstrap dan routing/cache/security header Vercel |
| `reports/` | Dokumen progress magang, PDF/DOCX dan backup lokal. Perlakukan sebagai aset pengguna; jangan menimpa/menghapus |

Dokumen proyek yang menjadi bukti checkpoint: [`README.md`](README.md), [`AUDIT-REPORT.md`](AUDIT-REPORT.md), [`PERFORMANCE-REPORT.md`](PERFORMANCE-REPORT.md), [`QUALITY-REPORT.md`](QUALITY-REPORT.md), [`TEST-REPORT.md`](TEST-REPORT.md), [`FINAL-OPTIMIZATION-REPORT.md`](FINAL-OPTIMIZATION-REPORT.md), laporan PHASE 5A/5B, dan dokumen FINAL PHASE 2/2.1 yang ditautkan pada bagian 11 dan 14.

## 5. Feature Inventory

- **Kiosk publik:** landing/form tamu, pemuatan daftar pegawai asynchronous, validasi, capture foto opsional, penyimpanan kunjungan, QR badge.
- **Gate publik:** formulir pendaftaran kunjungan dari Gate dan pass/token sesuai implementasi.
- **Scanner Gate terproteksi:** kamera/QR dan input alternatif yang tersedia, check-in/out, GateLog, daftar aktivitas dan kartu detail.
- **Operator:** dashboard statistik/chart, antrean kunjungan yang belum selesai, detail, aksi status, preview foto privat, polling, toast.
- **Administrator:** pengguna, pegawai, blacklist, laporan dan ekspor Excel, riwayat status, pengelolaan data/retensi serta backup/restore.
- **Identitas/akses:** login, verifikasi, role admin/receptionist, logout POST.
- **PWA:** manifest/service worker/offline fallback tercatat pada source/handoff; jangan cache data privat atau foto pada cache publik/offline.

Keberadaan fitur dalam source bukan bukti bahwa seluruh alur sudah diuji runtime.

## 6. Business Process & End-to-End Flows

### 6.1 Kiosk

1. `GET /` menampilkan landing dan form; daftar pegawai aktif diminta asynchronous melalui `GET /kiosk/employees`.
2. `POST /kiosk` menerima pendaftaran publik dengan throttle. `PhotoService` memeriksa data URL/JPEG/PNG, signature, batas ukuran dan kompresi bila tersedia.
3. Kunjungan dan foto terkait disimpan melalui implementasi database; response menampilkan alur badge/QR `/badge/{token}`.
4. Kunjungan Kiosk umumnya masuk status `pending` untuk verifikasi operator. **STATIC AUDIT:** cek controller/service untuk status aktual sebelum mengubah.

### 6.2 Gate

1. `GET/POST /gate/form` memproses form publik. Pendaftaran Gate dapat memulai kunjungan berstatus aktif dan mencatat scan masuk sesuai alur controller.
2. Operator yang sah membuka `/gate/scanner`; `POST /gate/scanner` memvalidasi token dan arah scan. Aktivitas disimpan pada `GateLog`.
3. `GET /gate/scanner/activities` menjadi sumber aktivitas dari database; halaman Gate Reports memiliki `/gate-reports` dan `/gate-reports/latest`.
4. Token checkout dibedakan dari token badge masuk pada model/source. Jangan mengasumsikan token atau record uji tertentu.

### 6.3 Dashboard/operator

Dashboard `/dashboard` menampilkan statistik, chart aktivitas berdasarkan minggu kalender W1–W5 yang tersedia, kunjungan terbaru dan antrean yang belum selesai. Dashboard latest endpoint dipoll; laporan fase mencatat interval 8 detik, timeout request 5 detik, concurrency guard dan visibility check. Nilai ini berasal dari audit/report/source pada checkpoint; verifikasi sebelum tuning.

Status model yang tercatat: `pending`, `waiting`, `active`, `completed`, `rejected`. Transisi di `VisitStatusService` tercatat:

| Aksi | Status asal | Status tujuan |
|---|---|---|
| Menunggu (`wait`) | pending | waiting |
| Check-in | pending/waiting | active |
| Check-out | active | completed |
| Accept delivery | pending | completed |
| Reject | pending/waiting | rejected |

`VisitStatusService` mengunci row di transaksi, mengecek status asal, mengubah status dan mencatat `VisitStatusHistory`. Jangan mutasi status langsung tanpa menilai audit/integritas transaksi.

### 6.4 Laporan dan administrasi

Laporan mendukung rentang periode dan export Excel; export semestinya mengikuti filter yang dipilih. Admin mengelola pengguna/pegawai/blacklist, data, retensi, backup/restore dan status history sesuai route dan role. Backup ZIP dan snapshot Aiven berbeda; arsip dapat mengandung PII/foto.

## 7. Database Schema & Relationships

Migration yang ditemukan di repository mencakup `users`, `employees`, `blacklists`, `visits`, `services`, field Gate, `gate_logs`, index kunjungan, `visit_photos`, `visit_status_histories` dan `retention_settings`, serta default role receptionist.

| Tabel | Fungsi/relasi yang tercatat |
|---|---|
| `visits` | Data tamu, tujuan, token, source, status, waktu check-in/out dan field Gate |
| `visit_photos` | Payload foto dan MIME type, terhubung ke kunjungan; endpoint privat |
| `gate_logs` | Event scan masuk/keluar, kunjungan dan waktu |
| `visit_status_histories` | Actor, aksi, status sebelum/sesudah, catatan dan waktu |
| `employees` | Pegawai tujuan/relasi kunjungan |
| `users` | Akun operator/admin dan role |
| `blacklists` | Daftar pembatasan tamu sesuai implementasi |
| `retention_settings` | Aturan retensi foto/kunjungan |

**Batas bukti:** daftar ini diturunkan dari migration dan model yang ada; status migration production Aiven UNKNOWN. Jangan menjalankan migration atau mengakses production DB saat tugas audit dokumentasi.

## 8. UI/UX Design System

Aturan historis yang tetap ditemukan dalam `tailwind.config.js`/CSS dan harus dipertahankan tanpa permintaan:

| Token | Nilai |
|---|---|
| `bank-blue` | `#1814F3` |
| `bank-navy` | `#343C6A` |
| `bank-bg` | `#F5F7FA` |
| `bank-light` | `#E6EFF5` |
| `bank-gray` | `#718EBF` |
| `bank-red` | `#FE5C73` |
| `bank-green` | `#41D4A8` |
| `bank-yellow` | `#FFBB38` |

- Font utama: Figtree.
- Tema gelap operator: canvas `#0b1220`, surface `#111c2e`, raised `#17243a`, muted `#1c2b42`, border `#28384f`, text `#e7eef9`, secondary `#9aacc4`.
- Logo Pelindo dan wordmark: `public/images/logo_pelindo_transparan_HD.png`; mark kecil: `public/images/logo_pelindo_aja.png`. **HISTORICAL change, still present per handoff/source:** wordmark diganti pada profile/layout/Gate/splash, mark kecil tetap untuk tile/icon.
- Hindari redesign, gradient/shadow/radius/animasi berlebihan, perubahan sidebar/header/layout/chart/tabel/navigasi, serta warna status “pelangi”. Status dashboard mengikuti warna netral seragam.
- Pertahankan light/dark theme, focus/keyboard affordance dan `prefers-reduced-motion`.

## 9. Authentication, Authorization & Security

- Public: kiosk, employee list (throttled), badge, Gate form/pass sesuai routes.
- `auth` + `verified`: dashboard, latest data, private photo, scanner, Gate activities/reports, status mutations.
- `auth` + `verified` + `role:admin`: users, employees, blacklist, reports/export, data management and status history. **VERIFIED:** route grouping diperiksa pada `routes/web.php`; tetap audit Gate/policy/controller untuk setiap resource.
- Logout POST. Registrasi akun publik tidak dipakai; admin membuat akun melalui menu terproteksi.
- PII (identitas, telepon, foto, QR/token, backup) jangan ditulis ke log, Git, laporan publik, atau dibagikan.
- Source audit PHASE 5B.5 mencatat route foto berotorisasi tetapi response foto MySQL menggunakan `Cache-Control: private, max-age=3600, immutable`; browser dapat menyimpan foto lokal hingga satu jam. Tidak public/CDN menurut konfigurasi, namun perlu review privasi terpisah jika relevan.
- `vercel.json` memuat security headers seperti nosniff, frame denial, referrer, permissions dan HSTS; runtime Vercel belum diverifikasi.
- Jangan menonaktifkan CSRF, middleware, noindex untuk halaman privat, atau validasi server demi skor/kemudahan.

## 10. Integration & Deployment Architecture

- Vercel menjalankan Laravel melalui `api/index.php` dengan runtime terkonfigurasi di `vercel.json`; output Vite berada pada `public/build`.
- MySQL Aiven adalah target production historis. Kredensial/secret `.env` tidak dibaca/dicatat dalam memory ini.
- Vercel config lokal saat ini menambahkan `public, max-age=31536000, immutable` untuk `/build/assets/(.*)` saja; ini kebijakan konfigurasi, **bukan bukti header runtime**. HTML, manifest, dan endpoint dinamis tidak dicakup rule tersebut.
- Foto privat source diberi private cache seperti bagian 9. Service worker dilaporkan tidak menyimpan navigation/data/foto; cek `public/sw.js` sebelum perubahan PWA.
- Jangan menjalankan deploy, push, migration, backup/restore, retention deletion, atau perubahan produksi tanpa instruksi eksplisit dan target jelas.
- Status Vercel deployment, runtime header CDN, migrasi Aiven dan ketersediaan/plan provider: NOT TESTED/UNKNOWN pada checkpoint ini.

## 11. Complete Development History

Dokumen lama dan laporan fase merupakan sumber rinci. Berikut ledger yang direkonsiliasi pada 27 November 2026:

| Tahap | Cakupan/progres yang terdokumentasi | Validasi dan batas |
|---|---|---|
| PHASE 1 — audit | Arsitektur, route, schema, security/performance baseline dan audit report | Static audit; tidak seluruh fitur browser/runtime |
| PHASE 2 — perbaikan awal | Kamera/foto, validasi payload, aset, aksesibilitas/SEO dan optimasi teknis awal; lihat laporan AUDIT/PERFORMANCE/QUALITY | Build/syntax/test terpilih; full suite pernah diblokir PDO SQLite pada checkpoint |
| PHASE 3 — quality | Labels/accessibility, metadata, noindex/privacy checks | Source audit; screen reader/browser belum diuji |
| PHASE 4 — test | Composer, route, build, Blade, PHP/JS lint, Pint, tes terpilih | Test report mencatat 5 lulus dan 49 database tests terhalang driver; Lighthouse/browser NOT TESTED |
| PHASE 5A | Active-week-only chart render, Axios tidak masuk global app entry, lazy thumbnail/decode, font preconnect | Awalnya chart 500 (`$step` scope) ditemukan saat validation lalu difix di `PERFORMANCE-PHASE-5A-FIX-REPORT.md`; jangan anggap laporan audit awal sebagai status akhir |
| PHASE 5A.1 | Excel test import dibetulkan ke facade resmi `Maatwebsite\\Excel\\Facades\\Excel`; business export tidak diubah | Laporan mencatat suite 55 tests/274 assertions PASS pada checkpoint; bukan re-run terkini |
| PHASE 5B investigation | Audit mobile performance candidate; LCP/CSS/JS/DOM/cache ditelaah statis | Investigation complete, tetapi LCP element/waterfall/trace aktual NOT TESTED |
| PHASE 5B.1 | Splash lifecycle: tidak menunggu seluruh `window.load`; DOM readiness, reveal/fallback/cleanup dan reduced motion | PASS WITH LIMITATIONS dalam laporan; browser runtime tidak tersedia |
| PHASE 5B.2 | Skeleton chart placeholders 420 → 7 (413 node lebih sedikit, 98.33% untuk placeholder tersebut); chart asli tidak diubah | Build/Blade/test tercatat; visual layout/browser NOT TESTED |
| PHASE 5B.3 | Bunny Fonts Gate preconnect ditambah `crossorigin`; global CSS splitting tidak dilakukan tanpa visual proof | PASS WITH LIMITATIONS; build dan tes tercatat |
| PHASE 5B.4 | Audit JS lintas halaman; event delegation aksi detail/foto tabel dashboard; polling tetap 8s, 5s timeout, overlap guard, visibility check; Lenis dynamic dan Anime badge entry | Build dan 55/274 suite tercatat PASS; browser/trace/Lighthouse NOT TESTED. Laporan menyebut listener tbody di satu bagian, tetapi diff/source yang diperiksa memasang document listener dengan containment checks—detail implementasi terkini mengungguli narasi lama |
| PHASE 5B.5 | Rule immutable satu tahun hanya pada asset fingerprint Vite; review private/cache/security | Build/manifest/route/Blade/Pint/55 tests 274 assertions/git diff check tercatat PASS; Vercel runtime/cache CDN NOT TESTED |
| FINAL PHASE 1 | Dashboard browser regression | **REPORTED** pengguna menyatakan aman/sudah diuji; laporan rinci bukti/skenario/browser tidak ditemukan, jadi bukan verifikasi independen |
| FINAL PHASE 2 | Kiosk/Gate regression | **STATIC AUDIT**; browser, submit, camera, QR, check-in/out tidak dijalankan; status laporan PASS WITH LIMITATIONS hanya untuk audit/checklist |
| FINAL PHASE 2.1 | Manual test guide | **MANUAL GUIDE**; bukan test run; gunakan database lokal terisolasi, data sintetis dan cegah WhatsApp produksi |
| Laporan magang | Dokumen DOCX/PDF dan revisi cover tersimpan di `reports/progress/` | File lokal ditemukan; isi/format tiap halaman tidak diaudit dalam rekonsiliasi ini |
| Perubahan lokal password | Validasi minimum 8 karakter, pesan Bahasa Indonesia, perubahan label form dan tests ditambahkan di working tree | **VERIFIED diff**, belum masuk commit dan belum divalidasi ulang. Jangan menandainya sebagai fase yang sudah selesai |

Laporan terkait: [`AUDIT-REPORT.md`](AUDIT-REPORT.md), [`PERFORMANCE-REPORT.md`](PERFORMANCE-REPORT.md), [`QUALITY-REPORT.md`](QUALITY-REPORT.md), [`TEST-REPORT.md`](TEST-REPORT.md), [`FINAL-OPTIMIZATION-REPORT.md`](FINAL-OPTIMIZATION-REPORT.md), [`PERFORMANCE-PHASE-5A-REPORT.md`](PERFORMANCE-PHASE-5A-REPORT.md), [`PERFORMANCE-PHASE-5A-VALIDATION-REPORT.md`](PERFORMANCE-PHASE-5A-VALIDATION-REPORT.md), [`PERFORMANCE-PHASE-5A-FIX-REPORT.md`](PERFORMANCE-PHASE-5A-FIX-REPORT.md), [`PHASE-5A-REPORT-TEST-FIX-REPORT.md`](PHASE-5A-REPORT-TEST-FIX-REPORT.md), [`PHASE-5B-INVESTIGATION-REPORT.md`](PHASE-5B-INVESTIGATION-REPORT.md), dan laporan [`PHASE 5B.1–5B.5`](PERFORMANCE-PHASE-5B.1-REPORT.md) (tautan berikut: [5B.2](PERFORMANCE-PHASE-5B.2-REPORT.md), [5B.3](PERFORMANCE-PHASE-5B.3-REPORT.md), [5B.4](PERFORMANCE-PHASE-5B.4-REPORT.md), [5B.5](PERFORMANCE-PHASE-5B.5-REPORT.md)). Pengujian lanjutan: [`FINAL-PHASE-2-KIOSK-GATE-TEST-REPORT.md`](FINAL-PHASE-2-KIOSK-GATE-TEST-REPORT.md), [`FINAL-PHASE-2.1-MANUAL-TESTING-GUIDE.md`](FINAL-PHASE-2.1-MANUAL-TESTING-GUIDE.md).

## 12. Technical Decision Log

1. **Blade + Laravel + Vite dipertahankan**; tidak migrasi ke React/Shadcn tanpa keputusan arsitektur beralasan.
2. **Chart dashboard tetap SVG/Blade** dan hanya minggu aktif dirender saat initial HTML; minggu lain dibangun saat dipilih. Pertahankan W1–W5 sesuai hari kalender bulan dan total yang ditentukan controller.
3. **Axios tidak masuk app global bundle**, tetapi package dan bootstrap file belum dihapus; audit consumer dahulu.
4. **Foto disimpan di MySQL `visit_photos`**, karena filesystem Vercel ephemeral bukan penyimpanan permanen. Jangan mengubah storage architecture tanpa keputusan.
5. **Status melalui service/transaction/audit** dan scanner activity tetap berasal dari GateLog.
6. **Tidak mengubah identitas visual**, token, logo, tipografi, komposisi dashboard, menu, status netral dan reduced motion tanpa permintaan.
7. **Cache publik immutable hanya aset hashed Vite**, bukan HTML/data/foto. Runtime Vercel masih perlu verifikasi.
8. **Tes database wajib terisolasi**, jangan pernah arahkan ke production Aiven.
9. **Tidak commit/push/deploy/migration otomatis**; patuhi instruksi terbaru pengguna.

## 13. Bug & Regression History

- **Historical:** GateController pernah mengalami `compact(): Undefined variable $activityDay`; handoff menyebut perbaikan dalam baseline sebelum popover aktivitas.
- **PHASE 5A regression:** Blade chart mengalami HTTP 500 `Undefined variable $step`; root cause scope/block Blade; diperbaiki dengan deklarasi variabel chart pada scope sebelum loop SVG. Laporan fix mencatat test chart 14/110 lulus.
- **PHASE 5A.1 test error:** Test export menggunakan facade import salah (`Illuminate\\Support\\Facades\\Excel`); diperbaiki hanya pada test menjadi facade package resmi. Laporan menyebut full suite 55/274 pass pada saat itu.
- **FINAL PHASE 1:** Pengguna melaporkan tombol “Detail & proses” tanpa aksi dan 2–3 scan Gate tidak terlihat pada laporan hari itu; screenshot menunjukkan kemungkinan kondisi/status/date filter, tetapi belum ada hasil investigasi data/request. **UNRESOLVED / NOT VERIFIED**; jangan menyatakan data terhapus atau menebak penyebab. Perlu meninjau date/timezone/filter, route/action eligibility, Network response dan GateLog lokal dengan izin.
- **Password profile:** Pengguna melaporkan password baru terlihat “Saved” namun login masih menerima password lama. Diff lokal saat ini menambah min:8/message bahasa Indonesia/test minimum, tetapi tidak ada bukti perubahan password aplikasi berhasil diuji. Treat as local work in progress.
- Manual guide mencatat risiko feedback saat retake kamera Gate gagal dan cleanup scanner saat `pagehide` perlu uji browser.

## 14. Testing & Validation History

Status istilah: **PASS** = benar-benar dijalankan dan lulus pada checkpoint yang disebut; **FAIL** = dijalankan dan gagal; **BLOCKED** = tidak berjalan karena environment; **NOT TESTED** = belum dilakukan; **STATIC AUDIT** = baca source/config saja; **MANUAL GUIDE** = skenario disiapkan; **REPORTED** = keterangan pengguna/laporan yang belum diverifikasi ulang.

| Pemeriksaan | Status terkini yang dapat dinyatakan | Bukti/batas |
|---|---|---|
| Vite production build | PASS (checkpoint PHASE 5B.5) | Laporan 5B.5 mencatat build 56 modules; bukan build ulang untuk perubahan lokal password/chart terbaru |
| Composer validation, route list, Blade clear/cache, PHP lint, Pint, JS syntax | PASS pada checkpoint 5B.5 | Laporan menyebut hasil lulus; tidak dijalankan ulang pada rekonsiliasi ini |
| PHPUnit full suite | PASS pada checkpoint PHASE 5B.5: 55 tests, 274 assertions | Bukan hasil sesudah perubahan working tree kini; saat ini status latest tree **NOT TESTED** |
| `git diff --check` | PASS pada pemeriksaan rekonsiliasi ini | Hanya memberi peringatan normal CRLF→LF untuk `vercel.json`; tidak ada whitespace error |
| Dashboard browser | REPORTED | Pengguna menyatakan FINAL PHASE 1 aman; skenario/browser detail tidak tersedia |
| Kiosk/Gate browser, camera, QR, mutations | NOT TESTED | FINAL PHASE 2 audit statis; FINAL PHASE 2.1 hanya panduan |
| Lighthouse/current runtime perf | NOT TESTED setelah fase cache | Baseline lama pengguna bukan hasil HEAD/runtime terkini |
| Vercel cache/CDN deployment | NOT TESTED | `vercel.json` source/config bukan bukti response production |
| Aiven migration/runtime | UNKNOWN / NOT TESTED | Jangan akses target tanpa tugas yang mengizinkan |

Catatan historis yang berbeda: PHASE 4 mencatat full PHPUnit BLOCKED karena PDO SQLite, lalu test terpilih; PHASE 5A report/fix mencatat chart test 14/110; 5A.1/5B.4/5B.5 kemudian mencatat 55/274. Jangan mencampur hasil antar-checkpoint atau mempresentasikan angka lama sebagai validasi working tree terkini.

## 15. Current Repository State

**VERIFIED pada 27 November 2026:**

- Branch `main`, HEAD `7da5563` (`update besar perbaiki bagian SOE,performance,accessibility dan best practice pd lighthouse`).
- `main` sejajar dengan `origin/main`; `git status -sb` menampilkan `## main...origin/main` dan tidak melaporkan ahead/behind.
- Handoff historis menyebut `026c170` sebagai HEAD terakhir pada 26 November; itu sudah bukan HEAD. History terbaru: `7da5563`, `026c170`, `d85da5c`, `a34203d`, `7ad8484`.
- Tidak ada staged diff. Working tree memiliki 13 modified tracked files dan untracked documentation/report files serta `reports/`.
- Modified tracked: `app/Http/Controllers/Auth/PasswordController.php`, `resources/js/app.js`, `resources/views/components/dashboard-skeleton.blade.php`, `resources/views/components/splash.blade.php`, `resources/views/components/visit-particle-chart.blade.php`, `resources/views/gate/form.blade.php`, `resources/views/layouts/operator.blade.php`, `resources/views/profile/partials/update-password-form.blade.php`, `resources/views/reception/dashboard.blade.php`, `tests/Feature/Auth/PasswordUpdateTest.php`, `tests/Feature/ReportChartTest.php`, `tests/Feature/VisitLatestTest.php`, `vercel.json`.
- Untracked laporan yang terlihat: `FINAL-PHASE-2-KIOSK-GATE-TEST-REPORT.md`, `FINAL-PHASE-2.1-MANUAL-TESTING-GUIDE.md`, `PERFORMANCE-PHASE-5A-REPORT.md`, `PERFORMANCE-PHASE-5A-VALIDATION-REPORT.md`, `PERFORMANCE-PHASE-5A-FIX-REPORT.md`, `PHASE-5A-REPORT-TEST-FIX-REPORT.md`, `PHASE-5B-INVESTIGATION-REPORT.md`, `PERFORMANCE-PHASE-5B.1-REPORT.md` through `.5`, and `reports/`.
- `reports/progress/` contains multiple DOCX/PDF progress report versions, a pre-cover backup and files named “Progress Project”; these were not opened or reconciled. Preserve all.
- Current local diff stat when checked: 13 files, 282 insertions, 115 deletions. `git diff --check` clean aside from line-ending normalization warning.
- No commit, push, reset, checkout, stash, clean, deployment or database action was performed for this memory task.

Uncommitted notable work visible in diff: password minimum length 8 and Indonesian validation messages/UI/test; chart locale/dynamic rendering details; event delegation/lazy thumbnails; skeleton/splash revisions; Gate font preconnect; Vercel hashed asset cache rule; report test/source changes. The entire local diff remains user-owned. Review it before any further edits; do not assume every diff item is proven complete or safe.

## 16. Current Development Status

- **Latest confirmed committed checkpoint:** `7da5563` on `main` and `origin/main`.
- **Latest overall workspace checkpoint:** 27 Nov 2026 with changes and reports uncommitted/untracked as enumerated in section 15.
- **Last fully reported test suite:** 55 tests / 274 assertions PASS at PHASE 5B.5 checkpoint. The new/modified files in current working tree have not been validated together in this reconciliation.
- **Last user-reported manual QA:** dashboard regression testing was said to be safe; no detailed test artifact was available to independently verify.
- **Latest documented project phase:** PHASE 5B.5 configuration/cache audit and final performance validation guide. FINAL PHASE 2.1 remains a guide, not executed browser QA.
- **Commit/push:** code HEAD is already on origin/main; local modifications and reports are not committed/pushed.
- **Deployment:** UNKNOWN/NOT TESTED; do not infer deployment from branch synchronization.

## 17. Known Issues & Technical Risks

1. Dashboard detail/action behavior and missing Gate report rows were reported by user; root cause unverified. Audit action rendering/status eligibility and actual report date/timezone/filter/request before changing.
2. Password change UX/validation was recently modified locally; “success” behavior / actual authentication with changed password needs isolated feature test and controlled browser test.
3. Kiosk/Gate camera lifecycle, permission-denied/device-busy errors, QR scanner CDN, scan idempotency and GateLog are not browser-tested.
4. No detailed evidence for dashboard browser scenarios; label REPORTED, not independently PASS.
5. Cache headers on Vercel/CDN are not runtime verified. Private photo response allows browser-private cache for one hour according to static report.
6. Production migration state (photo, audit/retention) and current Aiven service/plan are unknown. No production DB access in this task.
7. Lighthouse has historical reported baselines only; no current post-cache measurement. Never state current performance gains without a fresh repeatable measurement.
8. Uncommitted modifications to JS/Blade/controller/test/config can interact; do not overwrite; inspect `git diff` first.
9. WhatsApp integration’s production delivery behavior is not tested; QA guide requires verifying it cannot message real recipients.

## 18. Pending Tasks

- Reconcile and review all local changes with user task scope before editing; preserve unrelated report/DOCX assets.
- Run isolated targeted password update test and relevant tests after user authorizes task; confirm old/new credential behavior without exposing passwords.
- Investigate reported dashboard “Detail & proses” actions and Gate report missing visits using local/test environment evidence and only authorized data.
- Execute FINAL PHASE 2.1 manual Kiosk/Gate checklist on isolated local database with synthetic data; browser user performs camera/QR tasks.
- Capture sanitized Console/Network/HTTP results for authenticated dashboard and scanner; test camera stream cleanup.
- Verify Vercel response cache/security headers only when deployment/runtime testing is explicitly authorized.
- Rerun appropriate build, Blade, PHP/JS lint, formatting, and full SQLite suite against the exact final working tree.
- Review and reconcile DOCX/PDF progress deliverables only under an explicit document task; keep backups intact.

## 19. Next Development Roadmap

1. Establish a clean evidence baseline from the current local diff without discarding it; decide which uncommitted work is intended.
2. Resolve/reproduce operational reports (dashboard action visibility and Gate daily report) with request/route/controller/query/date evidence; protect PII.
3. Validate profile password update behavior (current password check, minimum 8 characters, confirmed password, Indonesian field errors, login after change) using isolated test data.
4. Complete browser QA guide scenarios for kiosk, camera, Gate form, scanner, check-in/out and failure paths in a local isolated environment.
5. Repeat full automated test/build suite against final tree; note any environment blocker honestly.
6. With explicit authorization, verify Vercel deployment/cache headers and authenticated flows. Do not push/deploy as part of a local audit unless separately requested.
7. Update phase reports and this memory only when supported by fresh evidence.

## 20. AI Agent Working Rules

1. Antigravity is expected to run as a VS Code extension on this same workspace. It does not inherit Codex conversation context.
2. First read this memory, [`ANTIGRAVITY_BOOTSTRAP.md`](ANTIGRAVITY_BOOTSTRAP.md), the old handoff and relevant linked reports; then inspect actual source and Git.
3. Before each implementation task, run `git status --short`, `git status -sb`, inspect `git diff` and `git diff --cached`, and identify untracked files. Do not reset/clean/stash/checkout over user work.
4. Map route → middleware/authorization → controller/request → service/model/schema → Blade/JS before editing a cross-module flow.
5. Treat code/schema/Git/actual test output/config as implementation truth; reports are contextual and can be stale.
6. Keep scope narrow. No architecture migration, redesign, business-logic changes, dependency additions, migrations, production DB access, retention deletion, backup restore, commit/push/deploy unless explicitly authorized.
7. Never place credentials, secrets, visitor PII, QR tokens or photos into source control/logs/docs. Don’t print `.env` values.
8. Tests that mutate/persist data must use isolated SQLite/test DB or approved local copy; never point test suite at Aiven production.
9. Distinguish PASS, FAIL, BLOCKED, NOT TESTED, STATIC AUDIT, MANUAL GUIDE and REPORTED. Don’t claim browser QA from source review or a user report without evidence.
10. Preserve Pelindo visual identity/tokens and status-neutral design. Respect keyboard use, dark theme and reduced motion.
11. After authorized edits, run relevant validations, review complete diff, list files changed, residual risk and commit/push/deployment status. Do not create commits automatically.
12. Update documentation after significant work without rewriting historical records; record a date/checkpoint and confidence label.

## 21. Knowledge Gaps & Unverified Information

- Thirteen attached `Pasted text.txt` copies were found to have the same SHA-256 hash; the representative attachment was checked against the current master prompt. They are duplicate instructions, not 13 distinct evidence sources. Earlier conversations outside the visible/current context were not independently reconstructed; repository documents and source were used rather than inventing unavailable details.
- The 13 attached text paths shown in prior UI were not opened in this reconciliation. The current master prompt and repository evidence were used; if attachments contain distinct decisions, inspect them before relying on those details.
- Full content of `HANDOFF-CODEX-ANTIGRAVITY.md` was read (253 lines); its garbled characters in PowerShell display suggest an encoding/display issue in the old file. Preserve it and avoid copying malformed text as authoritative.
- `reports/progress/` DOCX/PDF files and backup variants were listed but not opened; current document quality/version relationship remains unverified.
- No current runtime access to production, Aiven, Vercel project console, authenticated browser session, camera or scanner was used.
- Migration state on production, backup restore integrity against a separate copy, WhatsApp side effects, credentials rotation and Aiven service plan are unknown.
- Current complete PHPUnit/build results after all uncommitted edits are not available from this memory task; last reports are checkpoint-specific.
- User-reported desktop/mobile/browser behavior requires reproduction before root-cause claims.

---

**Agent transfer note:** For a new task, start from [`ANTIGRAVITY_BOOTSTRAP.md`](ANTIGRAVITY_BOOTSTRAP.md), recheck repository state, and act only on the next explicit user instruction.
