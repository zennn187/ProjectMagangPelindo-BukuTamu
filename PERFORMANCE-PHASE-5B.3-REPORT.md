# PHASE 5B.3 — CSS & Font Performance Optimization

Tanggal: 26 November 2026  
Status: **PASS WITH LIMITATIONS**

## File yang diubah

- `resources/views/gate/form.blade.php` — menambahkan `crossorigin` pada preconnect Bunny Fonts agar koneksi yang dibuka dapat digunakan oleh request font lintas origin.
- `PERFORMANCE-PHASE-5B.3-REPORT.md` — laporan ini.

File source CSS, `tailwind.config.js`, `vite.config.js`, layout operator, dan perubahan fase sebelumnya tidak diubah.

## Temuan CSS

- `resources/css/app.css` memuat Tailwind base/components/utilities dan custom component styles. Ukurannya pada build sebelum fase ini adalah **100,417 byte**; build sesudah perubahan tetap **100,417 byte (100.42 KB, 17.30 KB gzip)**. Jadi ukuran stylesheet tidak berubah.
- `tailwind.config.js` memindai seluruh `resources/views/**/*.blade.php`, seluruh `resources/js/**/*.js`, vendor pagination Laravel, dan compiled Blade views. Ini menghasilkan satu stylesheet lintas kiosk, gate, login/profile, operator, dan admin.
- Layout operator dan beberapa layout aplikasi memakai `resources/css/app.css` yang sama. Manifest Vite memuat satu entry CSS `resources/css/app.css`; pemisahan CSS berdasarkan route belum dikonfigurasi.
- Inklusi seluruh Blade adalah alasan penting agar utility dinamis, komponen bersama, tema, dan halaman lain tetap bergaya. Lighthouse mengestimasi 84 KiB unused CSS, tetapi tidak tersedia Coverage report untuk menentukan selector mana yang tidak dipakai pada dashboard. Mengurangi source content/safelist atau memecah stylesheet sekarang berisiko menghilangkan utility dari halaman kiosk/gate/admin/operator.
- Production build Vite menghasilkan CSS minified. Baseline pengguna menyebut estimasi minify 2 KiB, tetapi angka Lighthouse tidak diukur ulang. Sumber penghematan tersebut belum dipetakan; tidak ada minifier/dependency tambahan yang dipasang.
- Dashboard mempunyai CSS inline untuk modal dan live toast, sementara chart/splash mempunyai CSS komponen sendiri. Memindahkannya ke stylesheet global akan menambah CSS lintas halaman; memisahkannya memerlukan audit route dan visual regression yang belum tersedia.

## Temuan font dan render-blocking

- Layout operator memuat satu stylesheet Bunny Fonts untuk Figtree weights 400, 500, 600, 700 dengan `display=swap`, serta preconnect dengan `crossorigin`. Ini sesuai family dan weight yang dipakai utility Tailwind.
- Form Gate memakai stylesheet Figtree yang sama, tetapi preconnect-nya belum memakai `crossorigin`. Perbaikan fase ini menyamakan preconnect tersebut. Tidak ada perubahan font family, weight, desain, maupun stylesheet font.
- Tidak ditemukan asset font WOFF/WOFF2 Figtree lokal pada `public`/`resources`; stylesheet font tetap di-host Bunny. Ukuran file font per weight/subset dan jumlah request aktual tidak dapat diketahui tanpa Network trace.
- CSS app dan stylesheet Bunny masih berada di `<head>` dan tetap render-blocking. Menunda stylesheet secara asynchronous berisiko menampilkan fallback lebih lama, menyebabkan font swap/layout shift, atau FOUC. Preconnect sudah diterapkan; preload tambahan tidak ditambahkan tanpa bukti waterfall.
- Tidak ada link stylesheet Bunny ganda dalam satu layout yang diperiksa. Request ulang lintas navigasi/browser cache tidak dapat diverifikasi tanpa Network panel.

## Perubahan dan dampak

Perubahan runtime hanya menambahkan atribut `crossorigin` pada preconnect di halaman Gate. Hal ini memungkinkan koneksi preconnect anonymous cocok untuk pengambilan resource font cross-origin. Dampak waktu koneksi tidak diukur.

Pada dashboard, tidak ada perubahan CSS/font source karena audit tidak menemukan pemisahan yang aman tanpa Coverage serta uji visual lintas halaman. Ini mempertahankan utility, urutan CSS, theme initialization, Figtree, dan `display=swap`. Estimasi unused CSS 84 KiB dan render-blocking 850 ms belum dinyatakan selesai.

## Kompatibilitas dan risiko

- Utility Tailwind tidak dihapus; semua Blade/JS tetap termasuk dalam pemindaian content config.
- Layout dashboard/operator, kiosk, Gate, admin, auth, dan profile tidak kehilangan entry CSS.
- Preconnect Gate tidak mengubah tampilan atau perilaku halaman; hanya mode koneksi yang ditentukan.
- Risiko sisa utama: stylesheet global tetap membawa CSS lintas halaman, Bunny stylesheet tetap menjadi request render-blocking, dan payload font belum diukur.
- Browser/Lighthouse tidak tersedia, sehingga FOUC, fallback-to-Figtree swap, layout shift, aksesibilitas visual, serta performa mobile aktual belum diuji.

## Hasil validasi

| Pemeriksaan | Status | Hasil |
| --- | --- | --- |
| `npm run build` | PASS | Vite 7.3.6 membangun 56 modul. CSS 100,417 byte/17.30 KB gzip; app JS 62,920 byte/22.18 KB gzip. |
| Perbandingan ukuran CSS | PASS | Sebelum dan sesudah fase ini 100,417 byte; perubahan ini tidak mengubah stylesheet. |
| Manifest Vite | PASS | 4 entry diperiksa; file asset dan file CSS yang dirujuk tersedia. CSS tetap satu entry app. |
| `php artisan view:clear` | PASS | Compiled views dibersihkan. |
| `php artisan view:cache` | PASS | Blade templates cached successfully. |
| Full PHPUnit SQLite in-memory | PASS | 55 tests, 274 assertions; extension SQLite dimuat sementara untuk proses test. |
| Audit Tailwind content paths | PASS (source review) | Semua view/JS dan vendor pagination tetap tercakup; tidak ada source glob yang dikurangi. |
| `git diff --check` | PASS | Tidak ada whitespace error. |
| Browser visual/Lighthouse | NOT TESTED | Chrome, Edge, Chromium, Lighthouse, dan Playwright tidak tersedia. Baseline pengguna tidak diperlakukan sebagai hasil sesudah. |

## Status akhir

**PASS WITH LIMITATIONS.** Perbaikan preconnect Gate terpasang, build/Blade cache/full test/manifest validation lulus, dan stylesheet utama tetap kompatibel tanpa perubahan. Pengurangan CSS dashboard, cache behavior, font payload, render-blocking runtime, dan skor Lighthouse belum terbukti membaik; browser trace diperlukan sebelum perubahan CSS yang lebih luas.

Tidak ada perubahan JavaScript global, chart, skeleton, splash, controller, database, middleware, autentikasi, `.env`, konfigurasi deployment, commit, push, atau deployment.
