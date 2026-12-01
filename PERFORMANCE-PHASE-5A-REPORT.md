# Performance Phase 5A — Audit dan Optimasi

Tanggal pemeriksaan: 26 November 2026  
Branch/HEAD awal: `main` / `7da5563`  
Working tree awal: bersih; `main` sinkron dengan `origin/main`.

## 1. Kondisi awal

Baseline Lighthouse yang diberikan pengguna berasal dari `/dashboard?chart_week=5` dan belum diukur ulang pada sesi ini.

| Perangkat | Performance | FCP | LCP | TBT | CLS |
| --- | ---: | ---: | ---: | ---: | ---: |
| Desktop | 74 | 2.0 s | 2.0 s | 0 ms | 0 |
| Mobile | 55 | 7.9 s | 8.2 s | 110 ms | 0 |

Laporan Lighthouse yang disampaikan juga mencatat render-blocking resources, peluang optimasi gambar, unused CSS 71–72 KiB, unused JavaScript 21–30 KiB, minifikasi, main-thread work/long tasks, DOM size, document request latency, third-party resources, dan non-composited animations. Angka dan temuan tersebut diperlakukan sebagai baseline yang diberikan, bukan hasil pengukuran ulang.

## 2. Temuan audit dan penyebab

### Dashboard chart dan DOM

`resources/views/components/visit-particle-chart.blade.php` sebelumnya merender SVG untuk seluruh 4–5 minggu di server. Setiap hari memiliki 60 elemen `<circle>` (12 × 5), ditambah elemen tabung, teks, dan judul. Minggu yang tidak dipilih hanya disembunyikan dengan `display:none`, sehingga semua node tetap dikirim, diparse, dan berada di DOM. Ini merupakan sumber yang terverifikasi dari pembesaran DOM dan kerja rendering chart.

### JavaScript global

`resources/js/app.js` mengimpor `resources/js/bootstrap.js`, yang mengimpor Axios dan memasangnya pada `window.axios`. Pencarian seluruh source aplikasi menemukan pemakaian Axios hanya pada bootstrap tersebut. Request aplikasi yang diperiksa menggunakan Fetch. Akibatnya Axios ikut dalam bundle operator meski tidak digunakan oleh source aplikasi.

### Foto pada tabel dashboard

Thumbnail foto tabel sudah dibatasi oleh pagination di sisi server dan endpoint foto tetap privat. Namun, thumbnail awal dan thumbnail hasil refresh AJAX tidak menggunakan lazy loading atau asynchronous decoding, sehingga gambar yang bukan konten penting awal dapat ikut bersaing untuk network dan decoding.

### Font dan CSS

Layout operator memuat stylesheet Figtree dari Bunny Fonts, yang merupakan permintaan lintas origin. Preconnect sebelumnya tidak mencantumkan `crossorigin`. CSS utama berasal dari satu entry Vite dan konfigurasi Tailwind memindai seluruh Blade serta JavaScript aplikasi. Hal tersebut konsisten dengan kemungkinan CSS lintas halaman yang tidak dipakai dashboard. Pemisahan CSS per halaman belum dilakukan karena CSS entry saat ini dipakai lintas alur dan perlu audit visual/browser lebih lanjut untuk menghindari kelas komponen yang hilang.

### Build dan animasi

Vite production build sudah melakukan minifikasi secara default dan menghasilkan asset bernama hash. Chart menggunakan animasi `transform` SVG untuk titik aktif. Perilaku animasi dan dukungan `prefers-reduced-motion` dipertahankan; peringatan non-composited animation belum dinyatakan selesai karena tidak ada pengukuran browser sesudah perubahan.

## 3. Perubahan yang dilakukan

| File | Perubahan | Alasan teknis |
| --- | --- | --- |
| `resources/views/components/visit-particle-chart.blade.php` | HTML awal hanya merender minggu aktif. Tombol minggu membawa deret nilai ringkas; SVG minggu lain dibentuk saat dipilih dan menggantikan SVG sebelumnya. | Menurunkan jumlah SVG node yang dikirim dan hidup pada DOM awal sambil mempertahankan semua minggu, total, label, aksesibilitas, URL, dan penyimpanan preferensi. |
| `resources/js/app.js` | Menghapus import bootstrap Axios yang tidak dipakai oleh source aplikasi. | Mengurangi JavaScript awal global tanpa mengubah request Fetch atau business logic yang ditemukan. |
| `resources/views/reception/dashboard.blade.php` | Thumbnail foto awal dan hasil refresh memakai `loading="lazy"` dan `decoding="async"`. | Menunda transfer/decoding foto di luar konten awal yang terlihat; preview foto tetap berjalan melalui tombol yang sama. |
| `resources/views/layouts/operator.blade.php` | Menambahkan `crossorigin` pada preconnect Bunny Fonts. | Membuat preconnect sesuai kebutuhan koneksi resource font lintas origin. |
| `tests/Feature/VisitLatestTest.php` | Memperbarui ekspektasi chart: seluruh nilai minggu tetap tersedia di tombol, tetapi hanya satu group minggu dirender ke SVG awal. | Mengunci perilaku DOM awal yang lebih kecil sekaligus mempertahankan cakupan tanggal akhir bulan dan isi chart. |
| `PERFORMANCE-PHASE-5A-REPORT.md` | Menambahkan laporan fase ini. | Mendokumentasikan audit, perubahan, validasi, dan keterbatasan. |

## 4. Hasil validasi

| Pemeriksaan | Status | Bukti/catatan |
| --- | --- | --- |
| `composer validate --no-check-publish` | PASS | `composer.json is valid`. |
| `php artisan route:list --except-vendor` | PASS | 66 route berhasil didaftarkan; tidak ada perubahan route. |
| `php artisan view:cache` | PASS | Blade templates cached successfully. |
| `npm run build` | PASS | Vite 7.3.6 membangun 56 modul. CSS 100.53 KB (17.31 KB gzip); bundle app 62.92 KB (22.18 KB gzip). |
| Perbandingan bundle app dengan build baseline sebelumnya | PASS sebagai perbandingan artefak | Build terdahulu yang tercatat menghasilkan app 114.73 KB (41.25 KB gzip). Artefak sekarang berkurang sekitar 51.81 KB raw/19.07 KB gzip. Ini perbandingan ukuran bundle, bukan bukti skor Lighthouse meningkat. |
| PHP lint untuk `tests/Feature/VisitLatestTest.php` | PASS | Tidak ada kesalahan sintaks. |
| Pint untuk `tests/Feature/VisitLatestTest.php` | PASS | Pemeriksaan format lulus. |
| JavaScript inline chart (`node --check`) | PASS | Script diekstrak sementara untuk pemeriksaan sintaks; file sementara dihapus setelah pemeriksaan. |
| `git diff --check` | PASS | Tidak ada whitespace error. |
| Test fitur chart | BLOCKED | PHPUnit memakai SQLite in-memory, tetapi PHP environment tidak memiliki driver `pdo_sqlite` (`could not find driver`). Test tidak mencapai assertion. Tidak ada koneksi ke database produksi. |
| Lighthouse ulang | NOT TESTED | Tidak tersedia browser/Lighthouse run yang sah dan konsisten pada sesi ini. Tidak ada skor “sesudah” yang diklaim. |
| Uji interaksi chart di browser/mobile | NOT TESTED | Build dan sintaks lolos, tetapi pergantian minggu belum diverifikasi dalam browser nyata pada environment ini. |

## 5. Risiko dan keterbatasan

- Perubahan rendering minggu selain minggu awal berlangsung di JavaScript. Sintaks sudah diperiksa dan Vite build lolos, tetapi interaksi visual dan pembaca layar belum dikonfirmasi melalui browser.
- Menghapus bootstrap dari entry global menghilangkan `window.axios`. Tidak ditemukan consumer dalam source repository; bila ada integrasi runtime eksternal yang mengandalkan global tersebut, integrasi itu perlu diverifikasi.
- Endpoint foto mengambil data privat dari database. Lazy loading menekan pemuatan awal, tetapi ukuran/format byte foto tidak dapat dioptimalkan di tahap ini tanpa pengukuran sumber gambar dan perubahan layanan/penyimpanan yang lebih luas.
- Skor Lighthouse, LCP/FCP/TBT sesudah perubahan, request latency, dan efek real-world belum diukur. Bundle berkurang tidak menjamin peningkatan skor tertentu.
- Test Laravel bergantung pada `pdo_sqlite` yang tidak tersedia di environment. Instalasi extension atau perubahan database test berada di luar perubahan fase ini.

## 6. Rekomendasi lanjutan

1. Jalankan Lighthouse mobile dan desktop pada URL dashboard autentikasi yang sama, viewport serta kondisi cache/network yang sama dengan baseline. Rekam kategori skor, LCP, INP bila tersedia, CLS, FCP, TBT, request, console, dan resource terbesar.
2. Uji tombol W1–W5 dan batas bulan pada browser, termasuk keyboard, tema terang/gelap, serta `prefers-reduced-motion`.
3. Jalankan test fitur menggunakan environment PHP yang memiliki `pdo_sqlite` dan database test terisolasi.
4. Gunakan Coverage/Performance panel untuk memetakan CSS/JS yang benar-benar tidak digunakan di dashboard. Pertimbangkan pemisahan CSS hanya setelah kelas lintas layout dan seluruh halaman operator diverifikasi.
5. Ukur ulang font stylesheet dan sumber gambar aktual sebelum melakukan perubahan preload, format, atau thumbnail; jangan mengekspos foto privat atau mengubah penyimpanan database.

## 7. Pekerjaan yang belum selesai

- Pengukuran Lighthouse sesudah perubahan dan perbandingan skor sebelum/sesudah.
- Uji browser end-to-end dashboard, chart mingguan, tabel, dan refresh AJAX.
- Test suite Laravel pada runtime dengan driver SQLite.
- Investigasi berbasis Coverage terhadap sisa unused CSS/JavaScript dan audit komposisi animasi melalui trace browser.
- Verifikasi Core Web Vitals aktual pada pengalaman pengguna; pengukuran laboratorium saja tidak mewakili data lapangan.

Tidak ada migration, perubahan database, `.env`, kredensial, commit, push, atau deployment yang dilakukan.
