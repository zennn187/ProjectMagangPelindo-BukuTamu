# PHASE 5B.4 — JavaScript Performance Optimization Report

## 1. Ringkasan

Status: **PASS WITH LIMITATIONS**.

Audit menemukan helper global dipakai lintas kiosk, Gate, dashboard, admin, profil, dan autentikasi. Memecah atau menunda helper tersebut berisiko menimbulkan race condition pada form konfirmasi, toast, Alpine, dan loader submit. Optimasi aman yang diterapkan terbatas pada listener aksi tabel dashboard: satu delegated click listener kini melayani tombol detail dan preview foto pada baris awal maupun baris yang dibuat ulang oleh polling.

Tidak ada perubahan pada business logic, endpoint, autentikasi, CSS, chart, skeleton, splash, maupun frekuensi polling. Build dan full PHPUnit lulus. Browser automation dan Lighthouse tidak tersedia di environment ini, sehingga interaksi runtime dan skor performa belum diukur ulang.

## 2. Temuan sebelum optimasi

- `resources/js/app.js` dimuat oleh layout operator, guest, dan app. Alpine digunakan melalui `x-data`/`x-init` pada navigasi, modal, login, kiosk, dan elemen layout. Toast digunakan di dashboard, kiosk, dan Gate; dialog digunakan oleh form admin serta aksi dashboard; loader dan konfirmasi submit berlaku lintas halaman. Karena itu helper tersebut tetap global.
- Lenis telah menggunakan dynamic import dan hanya dipanggil pada halaman dengan `data-lenis`; halaman kiosk yang memakainya juga memeriksa `prefers-reduced-motion`.
- Anime.js hanya diimpor oleh `resources/js/badge.js`, yang menjadi entry terpisah untuk halaman badge. Tidak masuk ke entry dashboard.
- `axios` masih tercantum di package dan `resources/js/bootstrap.js` masih mengimpornya, tetapi `app.js` tidak lagi mengimpor `bootstrap.js`; tidak ditemukan `window.axios` atau import Axios pada entry/script view yang diaudit. Dependency tidak dihapus karena penghapusan package di luar scope dan perlu tinjauan terpisah.
- Script dashboard memang hanya dirender pada dashboard. Polling awal dan interval 8 detik tetap ada, dengan request dijaga agar tidak tumpang tindih dan request berkala dilewati ketika dokumen tersembunyi. `visibilitychange` meminta refresh ketika tab kembali terlihat. Interval dan alur tersebut dipertahankan.
- Sebelumnya listener foto/detail dipasang ke setiap elemen hasil render, lalu pemasangan diulang setiap polling mengganti isi tabel. Endpoint mengembalikan maksimal lima kunjungan per halaman. Dengan demikian, setiap render dapat memasang sampai sepuluh listener untuk aksi ini (maksimal lima foto dan lima tombol detail), walau elemen lama ikut terhapus saat `innerHTML` diganti.
- Baseline bundle dari pengguna adalah 62,920 byte / 22.18 KB gzip untuk app JS. Angka Lighthouse unused JavaScript dan empat long tasks belum diverifikasi dengan coverage atau Performance trace, sehingga tidak diatribusikan sebagai dampak fungsi tertentu.

## 3. File yang diubah

- `resources/views/reception/dashboard.blade.php` — mengganti listener per elemen foto/detail dan fungsi rebinding dengan satu delegated click listener pada `<tbody>`. Listener memeriksa target button di dalam tbody dan tetap memakai data/handler detail yang sama. Pemanggilan bind ulang setelah penggantian baris dihapus.
- `PERFORMANCE-PHASE-5B.4-REPORT.md` — laporan fase ini.

Perubahan lama pada working tree dari PHASE 5A sampai 5B.3 dipertahankan; beberapa di antaranya juga menyentuh dashboard dan `resources/js/app.js`. Tidak ada perubahan baru pada app.js dalam fase ini.

## 4. Perubahan implementasi dan dampak

- Satu listener pada `<tbody>` menangani klik `.photo-preview` maupun `.detail-visit-btn`, termasuk target klik berupa elemen turunan di dalam tombol.
- Event delegation menghilangkan hingga sepuluh listener per render tabel untuk kedua aksi tersebut; menjadi satu listener tetap walau polling mengganti baris. Pengurangan maksimum relatif pada listener aksi tabel ini adalah 9 listener per render (10 menjadi 1). Ini mengurangi alokasi/listener bookkeeping, tetapi dampak waktu eksekusi nyata belum diukur.
- Tidak ada dependency dipindahkan atau dihapus. Import Lenis tetap dinamis, Anime.js tetap terpisah pada entry badge, Alpine dan helper lintas halaman tetap global, Axios tetap berada dalam dependency tree tetapi tidak masuk app bundle.
- Ukuran app JS sesudah build: **62.92 kB (62,920 byte), 22.18 kB gzip**, sama dengan baseline yang disampaikan pengguna. Kode dashboard inline tidak dihitung dalam bundle Vite ini. Build tidak menunjukkan perubahan ukuran bundle karena app entry tidak diubah.

## 5. Hasil validasi

- `npm run build` — **PASS**, Vite mentransformasi 56 modul. Output: app JS 62.92 kB / 22.18 kB gzip; Lenis dynamic chunk 18.71 kB / 5.45 kB gzip; badge JS 38.51 kB / 15.63 kB gzip. Manifest berhasil dibaca dan menunjukkan Lenis sebagai dynamic import, sedangkan app dan badge merupakan entry terpisah.
- `composer validate --no-check-publish` — **PASS**, `composer.json` valid.
- `php artisan view:clear` — **PASS**.
- `php artisan view:cache` — **PASS**.
- Full PHPUnit: `php -d extension=sqlite3 -d extension=pdo_sqlite vendor/bin/phpunit` — **PASS**, 55 tests, 274 assertions.
- `git diff --check` — **PASS** pada pemeriksaan awal; pemeriksaan akhir setelah laporan juga dijalankan.
- `npm ls --depth=0` — **PASS**, dependency top-level terpasang tanpa dependency hilang.
- Pemeriksaan source menemukan tidak ada pemakaian `window.axios` pada views/entry yang diaudit. Import Axios tersisa di file bootstrap yang tidak diimpor oleh app entry.
- Polling tetap 8 detik; guard concurrent request, timeout 5 detik, dan refresh saat tab terlihat tetap ada pada source. Tidak ada runtime browser untuk menguji perilaku tersebut secara interaktif.

## 6. Risiko dan keterbatasan

- Browser automation, browser executable, dan Lighthouse tidak tersedia/terpasang di environment ini. Preview foto, modal detail, interaksi keyboard, polling di tab terlihat/tersembunyi, console error, long tasks, dan skor Lighthouse **belum diuji runtime**.
- Perubahan event delegation diperiksa dari source dan melewati build serta suite PHPUnit, tetapi PHPUnit tidak mengeksekusi interaksi JavaScript browser.
- Tidak ada Performance trace atau coverage JavaScript, jadi empat long tasks dan estimasi unused JS 62 KiB belum memiliki root cause terukur. Bundle 62.92 kB bukan bukti semua byte tersebut terpakai maupun tidak terpakai.
- Package Axios tetap ada dalam dependency tree dan `resources/js/bootstrap.js` masih mengimpornya. Penghapusan package/file tidak dilakukan karena membutuhkan audit kompatibilitas terpisah.

## 7. Rekomendasi dan pekerjaan belum selesai

1. Jalankan pengujian browser yang sah pada dashboard: klik thumbnail dan detail sebelum/sesudah polling, serta cek polling saat tab disembunyikan lalu ditampilkan kembali.
2. Ambil Lighthouse mobile/desktop dengan kondisi konsisten dan Performance trace/coverage untuk mengidentifikasi kode yang benar-benar tidak terpakai serta penyebab long tasks.
3. Audit terpisah apakah `axios` dan `resources/js/bootstrap.js` memang tidak diperlukan lagi di semua flow sebelum mempertimbangkan penghapusan dependency.

Skor Lighthouse dan peningkatan performa aktual belum diklaim.
