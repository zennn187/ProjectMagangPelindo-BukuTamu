# FINAL PHASE 2 — Kiosk & Gate Browser Regression Test Report

## 1. Ringkasan pengujian

Status akhir: **PASS WITH LIMITATIONS**.

Pengujian browser Kiosk dan Gate **belum dijalankan**. Tidak ada klaim bahwa form, kamera, QR scanner, check-in, check-out, Console, atau Network telah lulus runtime. Edge tersedia di mesin, tetapi tidak ada Playwright/Puppeteer/Lighthouse maupun kontrol browser yang dapat dipakai dalam sesi ini. Sesuai batasan, tidak ada form yang dikirim, QR yang dipindai, status kunjungan yang diubah, atau data produksi yang diakses.

Static source audit dan keberadaan production build lokal diperiksa. Temuan berstatus **static observation**, bukan hasil reproduksi browser. Checklist manual ada pada bagian 12.

## 2. Environment pengujian

- Repository: working tree lokal, branch `main`; terdapat perubahan lokal dari fase sebelumnya dan semuanya dipertahankan.
- Browser terpasang: Microsoft Edge **158.0.4370.33** (versi executable terdeteksi, tidak digunakan untuk membuka aplikasi).
- Browser automation: Playwright, `@playwright/test`, Puppeteer, dan Lighthouse tidak terpasang pada dependency proyek. Tidak ada koneksi browser automation aktif.
- Production build: `public/build/manifest.json` dan aset berikut tersedia saat pemeriksaan:
  - `assets/app-Cb5SYh28.js`
  - `assets/app-CyQWHWy5.css`
  - `assets/lenis-BBml_0t9.js`
  - `assets/badge-COSUbQB9.js`
- Build tidak dijalankan ulang pada fase pengujian ini; keberadaan manifest dan file hanya diverifikasi dari filesystem.
- Tidak ada permintaan HTTP lokal, database, `.env`, kredensial, atau database Aiven yang diakses.

## 3. Browser dan versi

Edge 158.0.4370.33 terpasang tetapi tidak dipakai untuk runtime test. Tidak ada versi browser pengujian yang dapat dicatat sebagai hasil uji, dan tidak ada screenshot hasil uji. Screenshot pada laporan ini: **tidak tersedia**.

## 4. Hasil pengujian Kiosk

| Area | Status | Bukti/keterangan |
|---|---|---|
| Initial load `/` dan error JavaScript | NOT TESTED | Tidak dibuka di browser; Console tidak direkam. |
| Desktop dan viewport mobile 390 px | NOT TESTED | Tidak ada inspeksi visual/responsive runtime. |
| Splash dan skeleton | NOT TESTED | Lifecycle tidak diuji di browser. |
| Membuka form dan memuat daftar pegawai | NOT TESTED | Source menunjukkan event `openForm()` serta request asynchronous ke `kiosk.employees` dengan timeout 5 detik; respons jaringan belum diuji. |
| Validasi kosong, telepon, karakter, dan feedback | NOT TESTED | Static source menunjukkan FormRequest dengan field required dan regex nomor telepon; tidak ada input yang disubmit. |
| Kamera, preview, ambil foto, ambil ulang | NOT TESTED | Source mengaktifkan kamera saat `kiosk:form-opened`, memperkecil foto hingga sisi maksimum 640 px, lalu menghentikan track setelah foto diambil. Tidak diuji di perangkat/browser. |
| Izin ditolak/kamera tidak tersedia/sedang dipakai | NOT TESTED | Error path terlihat pada source; tidak direproduksi. |
| Submit valid, response, foto tersimpan, duplikasi, error server | NOT TESTED | Tidak ada request POST `/kiosk`; database lokal tidak disentuh. |

### Static source observations — Kiosk

- Route pendaftaran publik adalah `POST /kiosk`; controller menggunakan `StoreKioskVisitRequest`, menyimpan visit dan foto dalam transaksi, serta menghasilkan QR token.
- Request frontend memakai same-origin credentials, CSRF token, status loading, dan mencegah klik tombol berulang dengan menonaktifkan tombol submit.
- Form mensyaratkan foto di sisi client. Jika browser gagal kamera, form menampilkan pesan dan mencegah submit tanpa foto.
- `MediaStream` dihentikan setelah foto diambil dan pada `pagehide`. Pengambilan ulang memulai kamera kembali. Perilaku saat form dipindahkan/ditutup belum teruji runtime.
- Daftar pegawai mempunyai fallback saat request gagal; keberhasilan dan tampilan fallback belum diuji.

## 5. Hasil pengujian Gate

| Area | Status | Bukti/keterangan |
|---|---|---|
| Initial load `/gate/form` dan kontrol | NOT TESTED | Tidak dibuka melalui browser; Console/Network tidak direkam. |
| Validasi field dan error message | NOT TESTED | Static source/FormRequest diperiksa; tidak ada submission. |
| Izin kamera, preview, capture, retake | NOT TESTED | Kode lifecycle diperiksa; kamera tidak diaktifkan. |
| Submit Gate Form dan pendaftaran tersimpan | NOT TESTED | Tidak ada request POST `/gate/form` dan tidak ada data uji dibuat. |
| Tampilan desktop/mobile | NOT TESTED | Tidak ada inspeksi visual. |

### Static source observations — Gate Form

- Route publik `GET/POST /gate/form`; POST memakai `StoreGateVisitRequest` dan throttle.
- Server memvalidasi nama, NIK 16 digit, institusi, tujuan, nomor telepon, foto opsional, dan persetujuan.
- Kamera hanya diminta setelah tombol kamera ditekan; stream dihentikan setelah capture berhasil, setelah pendaftaran berhasil, dan pada `pagehide`.
- Submit menonaktifkan tombol selama request dan menampilkan pesan untuk validasi, server error, atau status yang belum dapat dipastikan.
- **Risiko untuk diverifikasi:** handler kamera `Ulangi` menangkap kegagalan membuka kamera dengan `catch {}` kosong, sehingga jika kamera tidak bisa dibuka kembali, tidak ada pesan error eksplisit dari handler tersebut. Ini temuan source, belum direproduksi.

## 6. Hasil pengujian kamera

Semua skenario kamera berstatus **NOT TESTED**: izin allow/deny, perangkat tidak tersedia, kamera dipakai aplikasi lain, restart setelah retake, dan status indikator kamera setelah halaman ditinggalkan.

Static audit menunjukkan:

- Kiosk membuka kamera hanya saat event form dibuka, berhenti setelah capture dan saat `pagehide`.
- Gate Form membuka kamera atas tindakan pengguna, berhenti setelah capture/submit berhasil dan pada `pagehide`.
- Gate Scanner mencoba membuka kamera otomatis saat window `load`; tombol Mulai/Hentikan juga tersedia.
- **Risiko untuk diverifikasi:** pada script Gate Scanner tidak terlihat handler `pagehide` untuk menghentikan `Html5Qrcode`; kamera dihentikan melalui tombol Hentikan. Jangan anggap ini sebagai bug runtime sebelum diuji, tetapi pastikan indikator kamera berhenti saat menutup/navigasi dari halaman.

## 7. Hasil pengujian QR Scanner

Semua skenario scanner berstatus **NOT TESTED**: load `/gate/scanner`, izin kamera, QR valid/tidak dikenal, QR berulang, request error, kamera berhenti, dan membuka ulang scanner.

### Static source observations — Scanner

- `/gate/scanner`, `POST /gate/scanner`, dan aktivitas scanner berada di route group `auth` + `verified`; POST scan juga menggunakan throttle.
- Scanner menggunakan library `html5-qrcode` versi 2.3.8 dari CDN `unpkg.com`; ketersediaan CDN belum diuji.
- Scanner menggunakan kamera belakang, pemindaian 10 fps, lock 3 detik pada hasil decode, dan guard `scanInProgress` untuk menahan request berbarengan.
- Request scan mengirim kode ke endpoint server; hasil sukses/warning/error diproses untuk toast dan daftar aktivitas.
- Aktivitas diperbarui melalui polling 10 detik; request berjalan saat dokumen visible dan dijaga dengan flag poll.
- Scanner mencoba auto-start saat `load` dan mencoba kembali ketika tab kembali terlihat. Kegagalan kamera saat auto-start dibuat silent; tombol Mulai Kamera tetap tersedia.

## 8. Hasil check-in/check-out

Status: **NOT TESTED**.

Tidak ada QR yang dipindai dan tidak ada status kunjungan yang diubah. Dari source, controller Gate menangani entry QR, checkout token sekali pakai, transisi status melalui `VisitStatusService`, serta pencatatan `GateLog` dalam transaksi. Respons untuk barcode tidak dikenal, token checkout terpakai, status tidak sesuai, dan error server belum diuji melalui browser.

## 9. Console dan Network findings

- Console JavaScript errors: **NOT TESTED**.
- Network failed requests/HTTP status: **NOT TESTED**.
- Broken image/preview, request CDN `html5-qrcode`, dan request kamera: **NOT TESTED**.
- Tidak ada data Console, request headers, token, foto, atau PII yang dikumpulkan.

## 10. Bug dan risiko yang ditemukan

Belum ada bug yang dapat dinyatakan terkonfirmasi tanpa reproduksi browser. Risiko source yang perlu diverifikasi:

1. Gate Form menelan kegagalan kamera saat retake tanpa pesan eksplisit.
2. Gate Scanner auto-start kamera, tetapi tidak terlihat cleanup eksplisit pada `pagehide`; verifikasi indikator kamera saat menutup halaman.
3. Gate Scanner bergantung pada script CDN `unpkg.com`; koneksi atau pemblokiran CDN dapat menghalangi inisialisasi scanner.
4. Alur kamera, submit, dan QR tidak memiliki hasil browser/Network aktual dalam fase ini.

Tidak ada source code, dependency, konfigurasi, database, atau status kunjungan yang diubah.

## 11. Screenshot atau bukti

Screenshot hasil browser test: **tidak tersedia**, karena browser tidak dikendalikan dan test tidak dijalankan.

Bukti statis: manifest Vite dan aset build ditemukan; route/source controller, request validation, script kamera, dan route authorization dibaca. Bukti ini tidak menggantikan pengujian browser.

## 12. Checklist pengujian manual melalui Chrome/Edge DevTools

Jalankan menggunakan data uji sintetis pada database lokal yang terisolasi. Jangan memakai foto atau identitas pengunjung asli dan jangan mengirim form ke production.

### Persiapan

- [ ] Jalankan aplikasi lokal dengan production build: `npm run build`, lalu `php artisan serve`; jangan jalankan `npm run dev` untuk tes ini.
- [ ] Pastikan URL origin lokal sama sepanjang test, misalnya `http://127.0.0.1:8000`.
- [ ] Siapkan data uji untuk QR masuk dan checkout di database lokal. Jangan gunakan token atau data production.
- [ ] Buka DevTools (**F12**), tab **Console** dan **Network**. Aktifkan **Preserve log**, bersihkan log, dan pantau request Fetch/XHR.
- [ ] Atur viewport desktop, lalu ulangi dengan Device Toolbar sekitar **390 × 844 px**.

### Kiosk

- [ ] Buka `/`; cek tampilan, Console, request CSS/JS, splash, dan skeleton.
- [ ] Tekan tombol untuk membuka form. Pastikan kamera tidak aktif sebelum form dibuka dan daftar pegawai terisi.
- [ ] Kirim form kosong; pastikan error field terlihat. Uji nomor telepon dengan format valid dan invalid, serta karakter yang tidak diizinkan.
- [ ] Uji kamera dengan izin Allow: preview, ambil foto, ambil ulang, lalu kirim satu pendaftaran uji. Pastikan hanya satu POST `/kiosk`, response berhasil, dan QR badge ditampilkan.
- [ ] Periksa foto/preview dengan data uji; jangan menyimpan atau membagikan gambar asli.
- [ ] Uji izin kamera Block, kamera tidak tersedia, dan kamera sedang digunakan aplikasi lain. Catat pesan yang tampil.
- [ ] Setelah capture dan setelah meninggalkan halaman, pastikan indikator kamera/browser berhenti.
- [ ] Uji double-click submit pada data uji dan pastikan tidak membuat kunjungan duplikat.
- [ ] Uji Network **Offline** atau throttling untuk melihat pesan koneksi. Untuk respons 5xx, jangan kirim ulang sebelum status data uji diperiksa.

### Gate Form

- [ ] Buka `/gate/form`; uji seluruh field required, NIK bukan 16 digit, nomor telepon invalid, dan persetujuan kosong.
- [ ] Capture dan retake foto. Uji kegagalan kamera saat retake dan catat apakah pengguna mendapat pesan.
- [ ] Kirim hanya satu pendaftaran sintetis. Periksa POST `/gate/form`, status response, dan hasil sukses; jangan gunakan data tamu nyata.
- [ ] Pastikan kamera berhenti setelah capture, submit sukses, dan meninggalkan halaman.

### Gate Scanner

- [ ] Login manual dengan akun operator development yang sah, buka `/gate/scanner`, lalu cek Console/Network termasuk pemuatan script CDN.
- [ ] Uji Allow dan Block untuk kamera. Pastikan tombol Mulai/Hentikan dan input manual tetap tersedia.
- [ ] Gunakan QR uji untuk check-in dari status yang valid; periksa response POST `/gate/scanner`, status baru, GateLog, dan aktivitas.
- [ ] Uji checkout token valid satu kali, token yang sudah dipakai, barcode tidak dikenal, dan check-in pada status yang tidak sesuai.
- [ ] Pindai kode yang sama berulang cepat; pastikan tidak terjadi transisi atau GateLog ganda.
- [ ] Tekan Hentikan, tutup tab/navigasi ke halaman lain, lalu pastikan indikator kamera mati. Buka scanner kembali dan uji ulang.
- [ ] Pantau `/gate/scanner/activities` dan pastikan polling berhenti/berjalan sesuai visibilitas tab tanpa request gagal berulang.

### Bukti yang dicatat

- [ ] Catat browser/version, OS, viewport, tanggal, dan bahwa target adalah local build.
- [ ] Untuk tiap alur, catat status PASS/FAIL/NOT TESTED, status HTTP, pesan Console, dan request gagal.
- [ ] Jangan menyalin Cookie, CSRF token, QR token, foto, atau PII ke laporan.

## 13. Rekomendasi

1. Jalankan checklist pada browser lokal dengan akun/data uji sintetis sebelum menandai alur runtime sebagai PASS.
2. Verifikasi cleanup kamera Gate Scanner saat `pagehide` dan feedback saat kamera gagal dibuka ulang di Gate Form.
3. Catat keberhasilan pemuatan `html5-qrcode` dari CDN dan siapkan input manual hanya sebagai jalur alternatif yang memang sudah tersedia.
4. Setelah hasil manual tersedia, tambahkan bukti Network/Console yang sudah disanitasi ke laporan QA.

## Status akhir

**PASS WITH LIMITATIONS** — static source/build audit selesai dan checklist manual disiapkan. Seluruh pengujian browser, kamera, submit, QR, status, Console, dan Network tetap berstatus **NOT TESTED**. Tidak ada klaim PASS runtime.
