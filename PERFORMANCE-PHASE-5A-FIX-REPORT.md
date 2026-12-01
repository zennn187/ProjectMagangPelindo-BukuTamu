# PHASE 5A FIX — Dashboard Chart Rendering Regression

Tanggal: 26 November 2026  
Branch: `main`  
Baseline kode PHASE 5A: `7da5563`  
Status akhir: **PASS WITH LIMITATIONS**

## 1. Penyebab utama

Partial chart memakai direktif satu baris `@php($weekItems = $weeks[$activeWeek])` lalu langsung membuka blok `@php ... @endphp` untuk `$weekCount` dan `$step`. Blade mengompilasi bentuk tersebut menjadi ekspresi PHP yang tidak membuka blok normal, sehingga deklarasi setelahnya tidak berada dalam blok PHP yang valid. `$step` lalu tidak tersedia saat loop SVG menghitung `$center` dan `$tubeWidth`, menghasilkan HTTP 500.

Pemeriksaan compiled view sebelum perbaikan menunjukkan ekspresi `<?php($weekItems = ...)` disusul teks `@php ... @endphp`, bukan assignment dan deklarasi dalam satu blok PHP. Setelah perbaikan, compiled view berisi assignment `$weekItems`, `$visibleDayCount`, dan `$step` dalam satu blok `<?php ... ?>` yang selesai sebelum SVG group dan loop hari.

## 2. File yang diperbaiki

- `resources/views/components/visit-particle-chart.blade.php`
- `tests/Feature/VisitLatestTest.php`
- `PERFORMANCE-PHASE-5A-FIX-REPORT.md` (laporan ini)

Perubahan PHASE 5A lain yang sudah ada di working tree dipertahankan dan tidak disentuh untuk fix ini.

## 3. Detail perubahan

### Blade chart

- Mengganti direktif `@php(...)` dan blok PHP terpisah dengan satu blok `@php ... @endphp` yang menetapkan `$weekItems = $weeks[$activeWeek]`, `$visibleDayCount = max(1, $weekItems->count())`, dan `$step` sebelum SVG group/loop.
- Denominator selalu minimal 1; saat tidak ada data hari, tidak terjadi pembagian dengan nol.
- Tidak mengubah pengelompokan minggu, batas jumlah minggu, nilai harian, total kunjungan, jumlah titik, atau rumus posisi grafik.
- Menambahkan `data-locale` dari `app()->getLocale()` dan menggunakan locale tersebut (dengan fallback ke atribut `lang` dokumen) saat JavaScript membentuk label weekday/title. Ini menyelaraskan label dinamis dengan locale Laravel; layout operator juga menetapkan `lang` dari locale aplikasi.
- Data `data-values`, optimasi satu SVG group awal, dan mekanisme `replaceWith()` untuk mengganti group minggu tetap dipertahankan.

### Regression test

- Test chart November yang sudah ada memeriksa response 200, total/nilai, satu group chart awal, dan ketiadaan tanggal W5 dalam SVG awal saat W3 aktif.
- Menambahkan pemeriksaan data nilai akhir untuk Februari 2024 (29 hari), April 2026 (30 hari), dan Maret 2026 (31 hari): W5 berturut-turut berisi satu, dua, dan tiga nilai harian. Setiap response juga harus 200 dan memiliki tepat satu group chart awal.
- Test empat minggu untuk bulan 28 hari yang sudah ada tetap dijalankan.
- Test chart memeriksa `data-locale` sesuai locale Laravel saat test berjalan.

## 4. Hasil regression test

SQLite DLL tersedia di XAMPP, tetapi extension belum diaktifkan pada `php.ini`. Untuk menghindari perubahan konfigurasi, PHPUnit dijalankan dengan extension hanya pada proses PHP test:

```powershell
php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit tests/Feature/VisitLatestTest.php
```

Hasil: **PASS — 14 tests, 110 assertions**. Database test memakai konfigurasi PHPUnit `sqlite` dengan `:memory:`; tidak ada koneksi ke production.

Full suite dijalankan dengan:

```powershell
php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit
```

Hasil: 55 test, 271 assertion; seluruh test selain satu error ekspor laporan berjalan lulus. Error yang tersisa berada di `tests/Feature/ReportChartTest.php::test_report_period_cards_filter_database_data_and_export_the_selected_range`: test mengimpor `Illuminate\Support\Facades\Excel`, sedangkan facade Laravel Excel di dependency berada di `Maatwebsite\Excel\Facades\Excel`. File itu di luar scope chart dan tidak diubah. Jadi full suite bukan PASS penuh.

## 5. Hasil build dan validasi

| Pemeriksaan | Status | Hasil |
| --- | --- | --- |
| `php artisan view:clear` | PASS | Compiled views cleared. |
| `php artisan view:cache` | PASS | Blade templates cached successfully. |
| Compiled Blade inspection | PASS | Assignment `$weekItems`, `$visibleDayCount`, `$step` berada dalam satu blok PHP sebelum loop SVG. |
| Chart regression test | PASS | 14 test, 110 assertion. |
| Full PHPUnit suite | PASS WITH LIMITATION | 54 test lulus; 1 error dari 55 pada facade test ekspor laporan yang tidak terkait (271 assertion). |
| `composer validate --no-check-publish` | PASS | `composer.json is valid`. |
| `npm run build` | PASS | Vite membangun 56 modul; app 62.92 KB (22.18 KB gzip). |
| PHP lint | PASS | `tests/Feature/VisitLatestTest.php` dan `VisitController.php` tidak memiliki syntax error. |
| Pint | PASS | Test file lolos `vendor/bin/pint --test`. |
| JavaScript syntax | PASS | Inline script chart lolos `node --check`. |
| `git diff --check` | PASS | Tidak ada whitespace error. |

Build JS/CSS tidak berubah dari ukuran PHASE 5A; fix ini menyentuh Blade dan test saja.

## 6. Risiko yang masih tersisa

- Pergantian minggu W1–W5 belum diuji dalam browser nyata. Test server memvalidasi HTML awal dan data tombol, bukan eksekusi DOM JavaScript, keyboard, tema, atau reduced-motion.
- Lighthouse sesudah fix tidak dijalankan. Tidak ada klaim skor performa.
- Full suite tetap memiliki satu error import facade Excel yang tidak berkaitan dengan chart.
- Locale dinamis memakai `Intl.DateTimeFormat` pada browser. Nilainya sekarang berasal dari locale Laravel; browser tanpa dukungan locale tersebut dapat menggunakan fallback bawaan browser.

## 7. Status akhir

**PASS WITH LIMITATIONS.** Blocker HTTP 500 telah diperbaiki dan suite fitur chart lulus dengan SQLite test in-memory. Status tidak dinaikkan menjadi PASS karena satu test non-chart pada full suite error dan uji browser/Lighthouse belum dilakukan.

## 8. Rekomendasi berikutnya

1. Jalankan uji browser dashboard dengan sesi operator yang sah: W1–W5, pergantian berulang untuk memastikan hanya satu SVG group, data/label, keyboard, tema terang/gelap, dan reduced motion.
2. Perbaiki import facade pada test ekspor laporan dalam pekerjaan terpisah, lalu jalankan full suite kembali.
3. Setelah uji visual, ukur Lighthouse desktop/mobile menggunakan kondisi sebanding dengan baseline.

Tidak ada perubahan arsitektur, business logic, database, migration, `.env`, kredensial, commit, push, atau deployment yang dilakukan.
