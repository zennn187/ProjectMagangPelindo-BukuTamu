# PHASE 5A.1 — Fix Report Export Test

Tanggal: 26 November 2026  
Branch: `main`  
Status akhir: **PASS**

## 1. Penyebab error

`tests/Feature/ReportChartTest.php` mengimpor `Excel` dari namespace Laravel yang tidak menyediakan facade tersebut: `Illuminate\Support\Facades\Excel`. Package yang terpasang adalah `maatwebsite/excel` versi `3.1.70` (requirement `^3.1` di `composer.json`, versi terkunci di `composer.lock`). Facade resminya adalah `Maatwebsite\Excel\Facades\Excel`.

Controller `App\Http\Controllers\Admin\ReportController` sudah memakai facade resmi package tersebut untuk memanggil `Excel::download(new VisitsExport($from, $to), ...)`. Karena itu implementasi export tidak memerlukan perubahan; error hanya terjadi ketika test memanggil `Excel::fake()` melalui import yang salah.

## 2. File yang diperbaiki

- `tests/Feature/ReportChartTest.php`
- `PHASE-5A-REPORT-TEST-FIX-REPORT.md` (laporan ini)

## 3. Perubahan yang dilakukan

Mengganti import test menjadi `Maatwebsite\Excel\Facades\Excel` dan mengurutkannya sesuai Pint. Tidak ada perubahan pada controller, `VisitsExport`, package, business logic, query, atau database.

Test export tetap memeriksa nama file periode mingguan yang dipilih, record yang masuk ke export, heading, dan identitas data. Test memakai `Excel::fake()` dari package yang sama dengan controller.

## 4. Hasil test ekspor

Dijalankan pada konfigurasi PHPUnit SQLite in-memory, dengan extension SQLite dimuat hanya untuk proses PHP:

```powershell
php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit tests/Feature/ReportChartTest.php
```

**PASS — 2 tests, 19 assertions.** Test export periode terpilih dan test chart laporan keduanya lulus.

## 5. Hasil full PHPUnit suite

```powershell
php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit
```

**PASS — 55 tests, 274 assertions, tanpa failure atau error.** Test regresi chart PHASE 5A termasuk di dalam full suite.

Validasi tambahan:

- `composer validate --no-check-publish` — PASS.
- `php -l tests/Feature/ReportChartTest.php` — PASS.
- `vendor/bin/pint --test tests/Feature/ReportChartTest.php` — PASS.
- `git diff --check` — PASS.

## 6. Risiko yang masih tersisa

- `pdo_sqlite` tidak aktif secara default pada PHP CLI XAMPP, tetapi DLL tersedia. Test di atas menggunakan `-d extension=...` secara sementara dan database `:memory:` dari `phpunit.xml`; `php.ini` tidak diubah.
- Tidak ada risiko implementasi export baru dari perubahan ini karena hanya import test yang diperbaiki.

## 7. Status

**PASS.** Test export terkait dan seluruh 55 test dalam PHPUnit suite lulus tanpa error atau failure. Tidak ada database production yang digunakan atau diubah.

Tidak ada migration, perubahan `.env`, kredensial, commit, push, atau deployment yang dilakukan. Perubahan PHASE 5A tetap dipertahankan.
