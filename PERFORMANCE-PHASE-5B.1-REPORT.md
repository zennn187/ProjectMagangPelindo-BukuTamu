# PHASE 5B.1 — Splash Screen Performance Optimization

Tanggal: 26 November 2026  
Status: **PASS WITH LIMITATIONS**

## 1. File yang diubah

- `resources/views/components/splash.blade.php`
- `PERFORMANCE-PHASE-5B.1-REPORT.md` (laporan ini)

Perubahan PHASE 5A dan 5A.1 yang sudah ada tidak ditimpa. Tidak ada file lain yang diubah dalam fase ini.

## 2. Mekanisme sebelum dan sesudah

### Sebelum

- Pada kunjungan pertama per tab, komponen menandai `sessionStorage`, mengunci scroll body, lalu menunggu `window.load`.
- `window.load` menunggu seluruh resource halaman, termasuk resource yang bukan kebutuhan splash. Pada gambar/font/resource lambat, overlay dapat menutupi halaman sampai request selesai.
- Setelah siap, splash menunggu durasi minimum 1.2 detik (250 ms reduced motion), menahan 180 ms, lalu menunggu 550 ms setelah fade dimulai sebelum melepas overlay.
- Pengaman pemanggilan `finish()` berada pada 8 detik; pembersihan overlay kemudian masih menambahkan jeda animasi.

### Sesudah

- Kunjungan pertama menunggu `DOMContentLoaded`, bukan `window.load`; bila DOM sudah selesai diparse, timer minimum langsung dijadwalkan.
- Durasi minimum visual 1.2 detik (250 ms reduced motion) dipertahankan agar animasi masuk dan identitas splash tetap terlihat.
- Batas paksa mulai menutup splash menjadi 1.8 detik sejak script berjalan. Overlay karena itu tidak menunggu request gambar/font/nonkritis yang lambat atau gagal.
- Jeda tetap 180 ms dihapus. Class selesai dan fade-out dimulai bersamaan.
- Node dihapus saat `transitionend` opacity. Timer fallback 600 ms (100 ms reduced motion) menjamin scroll dipulihkan dan overlay dihapus jika event transisi tidak datang.
- Navigasi berikutnya dalam tab tetap melewati splash melalui `sessionStorage` yang sudah digunakan sebelumnya.

Markup logo/wordmark, warna, layout, keyframes animasi masuk, dan progress visual tidak diubah. Pada reduced motion, durasi transisi keluar juga dipangkas menjadi 0.001 detik.

## 3. Perubahan teknis

- Mengganti listener `window.load` dengan `document.DOMContentLoaded` dan menangani kondisi `document.readyState` selain `loading`.
- Memendekkan hard timeout 8,000 ms menjadi 1,800 ms.
- Menghapus timer jeda 180 ms sebelum fade.
- Menggunakan event `transitionend` untuk cleanup normal serta fallback timeout untuk mencegah overlay/scroll lock tertinggal.
- Menggunakan guard `finished`/`cleaned` agar dismissal dan cleanup tidak dijalankan ganda, serta membersihkan timer dan listener ketika overlay dilepas.
- Menghormati `prefers-reduced-motion` untuk durasi minimum dan durasi transition cleanup.

## 4. Dampak yang diharapkan

- Pada kondisi cepat, splash tetap menampilkan animasi masuk yang sama; dismissal dimulai setelah durasi minimum tanpa jeda 180 ms ekstra.
- Pada jaringan lambat, splash tidak lagi menunggu event `load`; konten halaman dapat mulai terlihat setelah DOM siap dan durasi minimum, walaupun resource nonkritis masih berjalan.
- Bila `DOMContentLoaded` tertahan atau transition event tidak datang, timeout membatasi masa overlay dan memastikan `body.style.overflow` dikembalikan.
- Perkiraan batas dari kode: hard fallback memulai dismissal pada 1.8 detik dan cleanup fallback selesai paling lambat sekitar 2.4 detik dari eksekusi script. Ini batas mekanisme, bukan hasil pengukuran browser atau jaminan LCP.

## 5. Hasil pengujian

| Pemeriksaan | Status | Bukti |
| --- | --- | --- |
| Simulasi lifecycle script | PASS | Node VM dengan mock DOM/timer memeriksa kunjungan pertama, tidak menunggu `load`, navigasi berikutnya via session flag, kondisi tanpa event siap/resource macet, fallback transition, dan reduced motion. |
| Blade cache | PASS | `php artisan view:clear` dan `php artisan view:cache` berhasil. |
| PHPUnit full suite | PASS | SQLite in-memory, extension dimuat sementara untuk proses test: `55 tests, 274 assertions`. |
| `git diff --check` | PASS | Tidak ada whitespace error. |
| Browser/Lighthouse desktop dan mobile | NOT TESTED | Chrome, Edge, Chromium, Lighthouse, dan Playwright tidak tersedia di environment ini. |
| Console error dan render visual nyata | NOT TESTED | Simulasi bukan browser; tidak ada klaim bebas error runtime/browser atau peningkatan skor Lighthouse. |

Full suite memverifikasi tidak ada regresi server-rendered pada halaman yang memakai komponen, tetapi tidak menggantikan uji browser pada mobile/desktop.

## 6. Risiko dan keterbatasan

- Elemen LCP dan perubahan FCP/LCP aktual belum diukur. Pengurangan waktu tunggu `load` diharapkan membantu reveal, tetapi dampaknya pada Lighthouse belum diketahui.
- Tampilan fade, scroll lock ketika transisi berjalan, error console browser, serta ukuran mobile/desktop belum diuji pada browser nyata.
- Timeout maksimum dihitung sejak script splash berjalan. Bila browser memblokir parsing sebelum komponen/script dapat dijalankan (misalnya stylesheet render-blocking di head), komponen splash belum aktif dan perubahan ini tidak mengatasi hambatan tersebut.
- Jika `sessionStorage` tidak tersedia, exception ditangani dan splash tetap berjalan dengan timeout, tetapi splash akan tampil lagi pada navigasi berikutnya karena flag sesi tidak dapat disimpan.

## 7. Status akhir

**PASS WITH LIMITATIONS.** Kode lulus lifecycle simulation dan seluruh PHPUnit suite. Browser visual dan Lighthouse tidak tersedia, sehingga hasil performa aktual serta perilaku lintas viewport belum diverifikasi.

Tidak ada perubahan CSS/JS global, skeleton, cache, controller, middleware, autentikasi, database, `.env`, konfigurasi deployment, commit, push, atau deployment. Perubahan PHASE 5A/5A.1 dipertahankan.
