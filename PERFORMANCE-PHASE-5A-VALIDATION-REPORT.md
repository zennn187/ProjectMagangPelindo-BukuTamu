# PHASE 5A — Validation & Regression Check

Tanggal: 26 November 2026  
Branch: `main` (tracking `origin/main`)  
Baseline implementasi: `7da5563`  
Status akhir: **FAIL**

## 1. Ringkasan validasi

Review menemukan satu regresi blocker pada perubahan chart: ketika view dashboard dirender, request gagal dengan HTTP 500 karena `$step` tidak terdefinisi pada `resources/views/components/visit-particle-chart.blade.php`. Test fitur yang sebelumnya terhalang SQLite berhasil dijalankan setelah extension DLL yang sudah tersedia dimuat hanya untuk proses PHPUnit; test gagal pada assertion pertama karena exception render tersebut.

Sesuai batasan tugas, source implementasi tidak diubah. Lighthouse dan interaksi browser tidak diuji karena browser automation/Lighthouse tidak tersedia di environment. Fase 5A belum layak dinyatakan lulus sampai regresi chart diperbaiki dan test diulang.

## 2. Review source per file

| File | Hasil review |
| --- | --- |
| `resources/views/components/visit-particle-chart.blade.php` | Pembagian hari ke W1–W5 tetap menggunakan blok tanggal 1–7, 8–14, dan seterusnya seperti sebelumnya. `data-values`, total, rentang, serta awal hari disiapkan dari data tiap minggu. `renderWeek()` membangun satu group lalu `replaceWith()` group lama, jadi pola kode dimaksudkan mencegah akumulasi group. **Namun renderer Blade rusak saat runtime:** direktif `@php($weekItems = $weeks[$activeWeek])` tepat sebelum blok `@php` berikut dikompilasi menjadi PHP yang membuat assignment `$step` tidak berjalan dalam blok PHP yang benar. Test menangkap `Undefined variable $step` pada saat membuat koordinat chart. Karena itu tanggal, total, label, batas bulan, dan pergantian SVG belum tervalidasi lewat response runtime. |
| `resources/js/app.js` | Import `resources/js/bootstrap.js` dilepas. Pencarian repo tidak menemukan consumer `window.axios` selain bootstrap yang menetapkannya. Referensi Axios lain hanya package metadata dan catatan audit. Tidak ditemukan request source yang bergantung pada global itu. |
| `resources/views/reception/dashboard.blade.php` | Thumbnail tabel awal dan hasil polling memakai `loading="lazy"` serta `decoding="async"`. Tombol preview awal memasang listener saat setup; setelah polling mengganti isi tabel, `bindPhotoPreview()` dipanggil lagi. Pemanggilan modal tetap menggunakan `data-photo`. Review source tidak menunjukkan alur preview terhapus; interaksi aktual belum diuji browser. |
| `resources/views/layouts/operator.blade.php` | Perubahan hanya menambahkan atribut `crossorigin` ke preconnect Bunny Fonts pada layout operator bersama. Tidak ditemukan perubahan struktur autentikasi atau navigasi. Efek visual/runtime font belum diuji browser. |
| `tests/Feature/VisitLatestTest.php` | Ekspektasi test diperbarui agar hanya satu SVG group berada pada HTML awal dan nilai W5 tetap tersedia dalam atribut tombol. Test ini justru menemukan kegagalan render yang dibahas di atas. |
| `PERFORMANCE-PHASE-5A-REPORT.md` | Laporan fase sebelumnya dibaca sebagai konteks. Tidak diubah. |

### Checklist chart dan UI

| Pemeriksaan | Status | Catatan |
| --- | --- | --- |
| Tombol W1–W5 tersedia pada bulan dengan 29–31 hari | PASS (static source) | Blade mengiterasi koleksi minggu yang dibatasi 4/5 berdasarkan panjang bulan. Bulan 28 hari mempertahankan empat tombol. |
| Nilai setiap minggu dan totalnya | BLOCKED | Nilai bersumber dari koleksi mingguan di Blade, tetapi request runtime gagal sebelum HTML terbentuk. |
| Label weekday/tanggal untuk minggu dinamis | NOT TESTED | JS membuat tanggal dari bulan dan `data-start-day`; tidak ada browser test. JS memakai `Intl` locale `id-ID`, sedangkan label awal mengikuti locale Laravel. Kesamaan label bergantung pada locale aplikasi. |
| Minggu lama diganti, tidak ditumpuk | PASS (static source only) | `current.replaceWith(group)` mengganti group yang ada; belum diuji DOM nyata. |
| Keyboard navigation | PASS (static source only) | Kontrol minggu berupa elemen `<button type="button">` native dan memiliki state `aria-pressed`; belum diuji keyboard/browser. |
| Tema terang/gelap | PASS (static source only) | Warna chart memakai CSS custom properties dan selector tema yang sudah ada; markup JS juga memakai variable warna yang sama. |
| `prefers-reduced-motion` | PASS (static source only) | Rule media query menonaktifkan animasi dot aktif, termasuk dot yang dibuat dinamis karena class sama. Belum diuji browser/OS setting. |
| Tidak ada consumer Axios tersisa | PASS (source search) | Pencarian seluruh repo non-vendor/non-build menemukan `window.axios` hanya di `resources/js/bootstrap.js`; bootstrap tidak lagi diimpor entry global. |
| Preview foto dan halaman operator lain | PASS (source review terbatas) | Mekanisme click binding awal dan binding ulang setelah polling tersedia. Tidak ditemukan referensi Axios dalam source halaman. Tidak ada runtime regression check lintas halaman. |

## 3. Hasil test chart

Perintah yang akhirnya memuat SQLite untuk satu proses PHPUnit:

```powershell
php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit tests/Feature/VisitLatestTest.php --filter=test_dashboard_chart_adds_a_fifth_week_for_month_end_days
```

Hasil: **FAIL**, satu test dijalankan, 1 assertion, response yang diharapkan 200 menerima 500. Exception:

```text
Undefined variable $step
View: resources/views/components/visit-particle-chart.blade.php
```

Trace menunjuk ke markup SVG yang menghitung posisi titik. Dengan demikian test tidak memverifikasi data/tanggal W1–W5 karena rendering berhenti lebih awal. Tidak ada perubahan source dibuat setelah temuan ini.

## 4. Hasil test environment

- PHP CLI: 8.2.35, konfigurasi `C:\xampp\php\php.ini`.
- `pdo_sqlite` tidak aktif pada konfigurasi saat ini. Kedua file extension tersedia: `C:\xampp\php\ext\php_pdo_sqlite.dll` dan `php_sqlite3.dll`.
- Baris `;extension=pdo_sqlite` dan `;extension=sqlite3` masih dikomentari.
- Test dijalankan dengan extension yang dimuat sementara melalui opsi `php -d`; tidak ada file konfigurasi yang diubah dan database yang digunakan tetap konfigurasi test SQLite `:memory:` dari `phpunit.xml`.
- Tidak ada akses ke database production.

Untuk mengaktifkan SQLite pada environment development XAMPP setelah mendapat izin mengubah konfigurasi lokal: buka `C:\xampp\php\php.ini`, ubah `;extension=pdo_sqlite` menjadi `extension=pdo_sqlite` dan `;extension=sqlite3` menjadi `extension=sqlite3`, simpan, lalu buka terminal PHP baru. Pastikan `php --ini` menunjuk ke file tersebut dan `php -m` menampilkan `pdo_sqlite` serta `sqlite3`; verifikasi driver dengan `php -r "var_export(PDO::getAvailableDrivers());"`. Alternatif satu kali tanpa mengedit INI adalah memuat kedua DLL dengan `php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit ...`.

## 5. Lighthouse dan browser

**NOT TESTED.** Tidak ditemukan executable Chrome, Edge, Chromium, Playwright, atau Lighthouse pada PATH; dependency browser automation/Lighthouse juga tidak terpasang pada proyek, dan tool browser tidak tersedia di sesi ini. Sesi autentikasi dashboard yang sah tidak tersedia untuk menguji halaman internal. Tidak ada kredensial yang diminta atau dicatat.

| Metrik / temuan | Desktop sesudah | Mobile sesudah |
| --- | --- | --- |
| Performance, Accessibility, Best Practices, SEO | NOT TESTED | NOT TESTED |
| FCP, LCP, TBT, CLS | NOT TESTED | NOT TESTED |
| Request terbesar, render-blocking, unused CSS/JS | NOT TESTED | NOT TESTED |

Skor baseline yang diberikan sebelumnya (Desktop 74, Mobile 55, dan metrik terkait) tidak dipakai sebagai hasil sesudah. Tidak ada klaim peningkatan Lighthouse.

## 6. Bug atau regresi yang ditemukan

1. **P0 untuk fungsi dashboard chart:** render dashboard gagal karena `$step` tidak tersedia setelah assignment `$weekItems` di dalam view. Bukti: test fitur memberi HTTP 500 dan error `Undefined variable $step` pada view chart.
2. **Risiko konsistensi label:** label chart dinamis selalu diformat `id-ID`, sedangkan label server-side mengikuti locale Laravel. Default config adalah `en` bila `APP_LOCALE` tidak disetel; deployment locale aktual tidak diverifikasi. Bila locale aktif bukan Indonesia, singkatan hari dapat berbeda sebelum dan sesudah memilih minggu.
3. Validasi aktual pemilihan minggu, konsistensi total, boundary bulan, tema, reduced motion, serta preview foto masih terbatas oleh belum tersedianya browser. Kegagalan render mencegah assertion test halaman untuk memverifikasi nilai chart.

## 7. Status kelayakan

**FAIL.** Dasar status: test khusus dashboard chart berhasil mencapai aplikasi ketika extension SQLite dimuat, kemudian gagal karena HTTP 500 saat render chart. Lighthouse serta browser interaction juga belum diuji. PHASE 5A belum layak diterima sebagai validasi regresi yang lulus.

## 8. Rekomendasi tindakan berikutnya

1. Perbaiki penempatan blok/directive PHP yang menghitung `$weekCount` dan `$step` pada partial chart agar variabel tersedia saat loop menggambar SVG. Perubahan ini sengaja tidak dilakukan pada fase validasi ini.
2. Jalankan ulang test W5 serta test bulan 28 hari dan Januari yang sudah ada di `VisitLatestTest` dengan SQLite test terisolasi.
3. Samakan strategi locale label dinamis dengan locale Laravel aktif, lalu uji label bulan/tanggal lintas boundary.
4. Setelah test server lulus, lakukan uji browser pada W1–W5, penggantian group berulang, keyboard, tema terang/gelap, reduced motion, dan preview foto.
5. Jalankan Lighthouse desktop/mobile pada `/dashboard?chart_week=5` memakai sesi autentikasi sah serta kondisi pengujian mendekati baseline. Catat semua kategori, metrik, request, render-blocking, dan unused assets.

Laporan ini satu-satunya file yang dibuat dalam validasi. Implementasi, `.env`, database, migration, commit, push, dan deployment tidak diubah.
