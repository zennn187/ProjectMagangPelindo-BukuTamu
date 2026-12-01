# PHASE 5B.5 — Cache Optimization & Final Performance Validation

## 1. Ringkasan hasil

Status akhir: **PASS WITH LIMITATIONS**.

Pemeriksaan source dan validasi lokal lulus. Saya menambahkan kebijakan satu tahun `immutable` hanya untuk file di `/build/assets/`, yaitu output Vite dengan nama fingerprint. HTML dan data dinamis tidak diberi cache publik. Konfigurasi statis Vercel tidak diuji pada deployment; header CDN sebenarnya masih harus diperiksa setelah deployment yang diizinkan.

### Baseline Lighthouse sebelum PHASE 5B.5

Angka berikut adalah baseline terbaru yang diberikan pengguna sebelum perubahan cache PHASE 5B.5. Ini bukan hasil pengujian setelah perubahan cache.

| Kategori | Mobile | Desktop |
|---|---:|---:|
| Performance | 86 | 99 |
| Accessibility | 93 | 93 |
| Best Practices | 100 | 100 |
| SEO | 58 | 58 |
| FCP | 3.3 s | 0.7 s |
| LCP | 3.3 s | 0.7 s |
| TBT | 20 ms | 0 ms |
| CLS | 0 | 0 |
| Speed Index | 3.3 s | 0.7 s |

Lighthouse tidak diukur ulang pada PHASE 5B.5; skor sesudah perubahan cache belum tersedia.

## 2. File yang diperiksa

- `vercel.json`, `api/index.php`, `bootstrap/app.php`, `app/Http/Middleware/SecurityHeaders.php`, `config/session.php`
- `vite.config.js`, `public/build/manifest.json`, seluruh entry dan chunk Vite hasil build
- `public/sw.js`, `public/pwa-register.js`
- `routes/web.php`, `routes/auth.php`, `app/Http/Controllers/VisitController.php`, serta controller Gate dan laporan
- View layout untuk operator, guest, login, dan Gate; metadata `noindex`
- Diff lokal PHASE 5A–5B.4, status Git, migration, dependency manifests, dan `.env`-related diff

## 3. File yang diubah pada PHASE 5B.5

- `vercel.json` — menambah header cache untuk `/build/assets/(.*)` saja.
- `PERFORMANCE-PHASE-5B.5-REPORT.md` — laporan ini.

Tidak ada file `.env`, credential, dependency manifest, migration, controller, route, atau database yang diubah. Tidak ada perubahan source fase sebelumnya yang dihapus.

## 4. Temuan audit cache

### Aset fingerprinted

Manifest Vite menunjuk ke file yang benar-benar ada:

- `assets/app-Cb5SYh28.js`
- `assets/app-CyQWHWy5.css`
- `assets/lenis-BBml_0t9.js` (dynamic import)
- `assets/badge-COSUbQB9.js`

Semua berada di `/build/assets/` dan mempunyai nama fingerprint. `manifest.json` sendiri tidak memiliki nama fingerprint dan sengaja tidak dicakup oleh aturan immutable.

Vercel merekomendasikan `max-age=31536000, immutable` untuk aset statis hashed serta mendukung aturan `headers` di `vercel.json`. Rujukan: [Cache-Control headers](https://vercel.com/docs/caching/cache-control-headers) dan [Vercel project configuration](https://vercel.com/docs/project-configuration/vercel-json).

### HTML dan halaman

Tidak ada aturan cache publik di Laravel untuk dashboard, login, kiosk, Gate, admin, atau profil. Source memakai session/middleware web; login dan redirect dashboard yang diuji lokal memberi `Cache-Control: no-cache, private`. Dashboard terautentikasi dan respons halaman operator lain tidak diuji dengan browser/session operator yang sah.

Layout guest, operator, dan halaman Gate yang diperiksa mempertahankan meta `noindex, nofollow`. Tidak ada pengubahan proteksi route atau robots directive.

### Data privat dan foto

- Route dashboard, feed terbaru, Gate scanner/activity, laporan, dan halaman admin berada di dalam middleware `auth`/role yang terlihat pada source. Tidak ditemukan kebijakan `public` atau `s-maxage` untuk respons data tersebut.
- Endpoint foto memeriksa Gate authorization. Response foto MySQL saat ini menetapkan `Cache-Control: private, max-age=3600, immutable`; fallback foto file menetapkan `private, max-age=3600`. Directive `private` mencegah penyimpanan Vercel CDN menurut kriteria cache Vercel, sehingga respons ini bukan `public immutable`. Namun browser dapat menyimpan foto selama satu jam. Karena foto pengunjung adalah data personal dan perubahan endpoint foto dilarang dalam scope ini, header tersebut tidak diubah. Pertimbangkan `private, no-store` pada audit privasi terpisah bila diperlukan untuk mencegah salinan lokal setelah hak akses dicabut.
- HTML dinamis, endpoint AJAX, dan unduhan laporan tidak diberi header `public, immutable` oleh source aplikasi.

### Service Worker dan file statis lain

`public/sw.js` memakai `fetch(..., { cache: 'no-store' })` untuk navigasi dan memakai precache cache-first hanya untuk offline page dan ikon. Service Worker tidak mengambil alih request `/build/assets/`, foto, atau endpoint data. Logo, gambar landing, ikon, `sw.js`, dan file statis lain tidak mempunyai aturan cache khusus dari perubahan ini; header CDN aktualnya tidak dapat disimpulkan dari source saja.

### Verifikasi header lokal

Dengan `php artisan serve` pada loopback:

- `HEAD /login` menghasilkan `200` dan `Cache-Control: no-cache, private`.
- `HEAD /dashboard` tanpa autentikasi menghasilkan redirect ke login dengan `Cache-Control: no-cache, private`.
- `HEAD /build/assets/app-Cb5SYh28.js` menghasilkan `200`, tetapi server PHP lokal tidak mengirim `Cache-Control` untuk file statis.

Pengujian tersebut memverifikasi Laravel/PHP lokal, bukan perilaku CDN Vercel. Tidak ada permintaan produksi, database Aiven, atau deployment yang dilakukan.

## 5. Kebijakan cache berdasarkan kategori

| Kategori | Kebijakan source/config | Status |
|---|---|---|
| `/build/assets/*` dengan fingerprint Vite | `public, max-age=31536000, immutable` dari `vercel.json` | Diterapkan; runtime Vercel belum diverifikasi |
| `public/build/manifest.json` | Tidak dicakup aturan immutable | Disengaja karena nama tidak fingerprinted |
| HTML dan halaman session | Laravel lokal teramati `private, no-cache`; tidak ada cache publik ditambahkan | Login/redirect diuji; halaman terautentikasi belum diuji runtime |
| Endpoint JSON/AJAX privat | Route terlindungi; tidak ada `public`/`s-maxage` pada source yang diaudit | Static audit; header runtime endpoint belum diperiksa dengan sesi sah |
| Foto pengunjung | `private, max-age=3600, immutable` (BLOB), atau `private, max-age=3600` (file) | Tidak public; browser masih boleh menyimpan lokal |
| Aset publik non-fingerprinted | Tidak ada aturan cache baru | Vercel runtime/default belum diverifikasi |

## 6. Hasil build dan validasi

- `npm run build` — **PASS**, Vite membangun 56 modul. App JS 62.92 kB / 22.18 kB gzip; CSS 100.42 kB / 17.30 kB gzip; Lenis dynamic chunk 18.71 kB / 5.45 kB gzip; badge JS 38.51 kB / 15.63 kB gzip.
- Validasi manifest — **PASS**, JSON terbaca, semua file entry ditemukan, dynamic import Lenis tercantum.
- `composer validate --no-check-publish` — **PASS**.
- `php artisan route:list` — **PASS**, 69 route tampil.
- `php artisan view:clear` — **PASS**.
- `php artisan view:cache` — **PASS**.
- PHP syntax checks untuk `api/index.php`, `VisitController.php`, `SecurityHeaders.php`, `ReportChartTest.php`, dan `VisitLatestTest.php` — **PASS**.
- Laravel Pint `--test` pada dua file test PHP yang berubah dari fase terdahulu — **PASS**.
- Full PHPUnit dengan SQLite in-memory: `php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit` — **PASS**, 55 tests, 274 assertions.
- `git diff --check` — **PASS**. Git memberi peringatan normal bahwa line ending working copy `vercel.json` dapat dinormalisasi ke LF pada penulisan berikutnya; tidak ada whitespace error.
- `vercel.json` — JSON valid dan format `headers`/`source` mengikuti pola dokumentasi Vercel.

## 7. Audit keseluruhan perubahan PHASE 5A–5B.4

Working tree berada pada branch `main`, commit terakhir `7da5563` (`update besar perbaiki bagian SOE,performance,accessibility dan best practice pd lighthouse`), tracking `origin/main`; tidak ada staged changes. Perubahan fase sebelumnya masih terlihat pada:

- `resources/js/app.js`
- `resources/views/components/dashboard-skeleton.blade.php`
- `resources/views/components/splash.blade.php`
- `resources/views/components/visit-particle-chart.blade.php`
- `resources/views/gate/form.blade.php`
- `resources/views/layouts/operator.blade.php`
- `resources/views/reception/dashboard.blade.php`
- `tests/Feature/ReportChartTest.php`
- `tests/Feature/VisitLatestTest.php`

Laporan fase sebelumnya juga masih ada sebagai untracked files. Review diff mengonfirmasi perubahan yang terlihat berkaitan dengan penghapusan bootstrap dari global bundle, skeleton, splash, chart, preconnect font, thumbnail/lazy loading dan delegated listener tabel, serta test chart/export. Tidak ditemukan perubahan pada `.env`, dependency manifest/lock, migration, kredensial, atau database. Tidak ada perubahan fase terdahulu yang ditimpa oleh fase ini.

Commit, push, dan deployment tidak dilakukan.

## 8. Risiko dan keterbatasan

- Header Vercel setelah build/deploy tidak dapat diverifikasi tanpa deployment aktif; konfigurasi `vercel.json` hanya divalidasi statis dan dengan JSON parse.
- Header aset pada `php artisan serve` bukan bukti header Vercel. Begitu juga header halaman operator terautentikasi dan endpoint API/foto belum ditangkap menggunakan sesi browser yang sah.
- Foto dapat tetap berada di browser cache hingga satu jam. Ini tidak public dan tidak masuk Vercel CDN cache, tetapi merupakan pertimbangan privasi untuk perangkat operator bersama.
- Browser automation dan Lighthouse tidak tersedia, sehingga metrik mobile/desktop, console, Network waterfall, dan regressi interaksi belum diuji. Tidak ada klaim skor performa meningkat.
- Perubahan `vercel.json` memerlukan validasi response header pada deployment sebelum kebijakan CDN dianggap terbukti berjalan.

## 9. Panduan Lighthouse final yang konsisten

### Localhost dengan production build

1. Pada checkout yang hendak diuji, jalankan `npm run build`, lalu `php artisan serve` tanpa `npm run dev`. Pastikan manifest merujuk ke aset `public/build/assets` hasil build.
2. Catat origin lokal sebagai baseline tersendiri (misalnya `http://127.0.0.1:8000/dashboard?chart_week=5`). Jangan gabungkan hasil localhost dengan production.
3. Untuk dashboard, login dengan akun development yang sah pada browser yang sama. Jangan memasukkan kredensial ke laporan atau source.
4. Di DevTools **Application → Service Workers**, catat status worker. Untuk cold-cache run, unregister worker lalu **Application → Storage → Clear site data**; ulangi langkah sama untuk setiap run. Jalankan warm-cache sebagai seri pengukuran terpisah jika ingin menilai kunjungan berulang.
5. Buka DevTools **Lighthouse**, jalankan Mobile dan Desktop terpisah dengan konfigurasi yang sama. Simpan URL, tanggal, browser/version, kategori, mode cache, dan screenshot/report masing-masing.

### Interaksi dashboard

1. Gunakan sesi operator sah dan URL `/dashboard?chart_week=5`.
2. Uji klik thumbnail, buka/tutup modal foto, tombol detail, dan tutup modal detail.
3. Biarkan halaman berjalan melewati interval polling 8 detik; pastikan daftar dan notifikasi berfungsi. Ulangi dengan tab hidden lalu visible.
4. DevTools **Console**: catat error. **Network**: catat status, ukuran, initiator, `Cache-Control`, `Age`, dan `x-vercel-cache` bila tersedia untuk dokumen, asset Vite, foto, dan request AJAX. Jangan menyalin Cookie/session headers.
5. Catat skor Performance, Accessibility, Best Practices, SEO; metrik FCP, LCP, TBT, CLS; resource terbesar; render-blocking; dan URL elemen LCP.

### Sebelum dan sesudah deployment

1. Simpan hasil localhost secara terpisah. Ambil production baseline dan hasil setelah deployment dalam tabel/sesi berbeda; gunakan device emulation, versi browser, URL, login, cache, dan pengaturan Lighthouse yang sama.
2. Setelah pemilik melakukan deployment, verifikasi deployment `Ready`, lalu tangkap header untuk `/build/assets/<hash>.js`, `/build/assets/<hash>.css`, `/login`, dashboard terautentikasi, `/dashboard/latest`, dan foto melalui sesi sah. Pastikan hanya aset fingerprinted mendapat `public, max-age=31536000, immutable`; respons privat tidak mendapat `public`/`s-maxage`.
3. Ulangi test interaksi dashboard dan Lighthouse mobile/desktop. Catat hasil aktual, tanpa mengisi metrik yang tidak tersedia.

## 10. Pemisahan status

- **Lulus terukur lokal:** build, manifest, Composer, route list, Blade clear/cache, PHP lint, Pint, PHPUnit, git diff check, JSON `vercel.json`, header login/unauthenticated redirect lokal.
- **Static source audit:** Vercel cache rule scoping, auth grouping, foto private directives, robots/noindex, Service Worker, status diff dan file lingkungan.
- **Belum diuji runtime:** Vercel/CDN headers, authenticated dashboard/data/photo headers, browser interaction, Lighthouse desktop/mobile, console/network performance.
- **Perubahan konfigurasi diterapkan:** aturan cache satu tahun hanya untuk `/build/assets/(.*)` pada `vercel.json`.

Skor Lighthouse tidak diklaim ulang. Deployment, push, commit, dan database production tidak disentuh.
