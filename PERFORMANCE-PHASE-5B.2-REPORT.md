# PHASE 5B.2 — Dashboard Skeleton DOM Optimization

Tanggal: 26 November 2026  
Status: **PASS WITH LIMITATIONS**

## File yang diubah

- `resources/views/components/dashboard-skeleton.blade.php`
- `PERFORMANCE-PHASE-5B.2-REPORT.md` (laporan ini)

Perubahan PHASE 5A, 5A.1, dan 5B.1 dipertahankan. Tidak ada controller, chart utama, JavaScript global, middleware, database, `.env`, atau konfigurasi deployment yang diubah.

## Audit dan perubahan

Skeleton chart sebelumnya merender 60 `<div>` titik untuk setiap satu dari tujuh hari: **420 node titik placeholder**. Tiap tube memiliki satu wrapper tetap dan 60 child.

Placeholder kini memakai satu blok pulse vertikal di setiap tube. Wrapper tube tetap berukuran `h-[138px] w-[58px]`, sama seperti sebelumnya; tujuh slot hari, label, tab minggu, dan struktur kartu sekeliling tetap ada.

| Bagian | Sebelum | Sesudah |
| --- | ---: | ---: |
| Node titik/placeholder chart di dalam tujuh tube | 420 | 7 |
| Node wrapper tube | 7 | 7 |
| Pengurangan node pada bagian ini |  | **413** |

Jumlah ini dihitung dari loop Blade 7 hari × 60 titik. Jumlah total node seluruh halaman tidak diukur dari browser/runtime, sehingga tidak diklaim.

Teknik ini mempertahankan indikator loading chart tetapi mengurangi shimmer pada placeholder yang tidak menyampaikan data aktual. Slot outer chart tetap 170 px tinggi, tube tetap 138 × 58 px, dan lebar minimum chart tetap 560 px. Perubahan bentuk hanya berada di skeleton; chart SVG PHASE 5A dan dashboard setelah data siap tidak disentuh.

## Kompatibilitas dan risiko

- `resources/views/layouts/operator.blade.php` menyertakan skeleton dashboard pada shell operator; atribut `hidden` dipakai untuk route non-dashboard. `resources/views/kiosk/index.blade.php` juga menyertakan skeleton dashboard dalam container `hidden`. Kedua pemakaian tetap kompatibel karena struktur root dan slot luar skeleton tidak berubah.
- Skeleton dashboard tetap berada di lapisan layout di bawah splash PHASE 5B.1. Tidak ada perubahan z-index, timing, ukuran parent, atau lifecycle splash.
- Karena dimensi parent chart tetap, perubahan ini tidak mengubah tinggi layout skeleton dan tidak diharapkan menyebabkan layout shift. Ini hasil inspeksi struktur source, bukan pengukuran CLS browser.
- Bentuk visual placeholder chart berubah dari titik-titik ke satu bentuk pulse per hari saat loading. Setelah dashboard tampil, chart/data asli tidak berubah.
- Tampilan visual mobile/desktop saat loading belum dikonfirmasi dengan browser nyata.

## Hasil validasi

| Pemeriksaan | Status | Hasil |
| --- | --- | --- |
| `php artisan view:clear` | PASS | Compiled views dibersihkan. |
| `php artisan view:cache` | PASS | Blade templates cached successfully. |
| Full PHPUnit dengan SQLite in-memory | PASS | `55 tests, 274 assertions`; extension SQLite dimuat sementara untuk proses test. |
| `npm run build` | PASS | Vite membangun 56 modul; CSS 100.42 KB (17.30 KB gzip), JS app 62.92 KB (22.18 KB gzip). Build memvalidasi utility Tailwind skeleton. |
| `git diff --check` | PASS | Tidak ada whitespace error. |
| Audit pemakai skeleton | PASS (source review) | Komponen dipakai oleh operator layout dan sebagai skeleton tersembunyi pada kiosk; tidak ada controller/data flow yang berubah. |
| Browser/Lighthouse | NOT TESTED | Chrome, Edge, Chromium, Lighthouse, dan Playwright tidak tersedia. Tidak ada klaim skor performa atau CLS membaik. |

## Status akhir

**PASS WITH LIMITATIONS.** Pengurangan 413 node placeholder dihitung dari loop source, Blade cache/full PHPUnit/build lulus, dan chart utama tidak berubah. Validasi visual loading serta pengukuran DOM/CLS/Lighthouse nyata masih memerlukan browser.

Tidak ada commit, push, deployment, migration, atau akses/perubahan database yang dilakukan.
