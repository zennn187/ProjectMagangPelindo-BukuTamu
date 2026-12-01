# FINAL PHASE 2.1 — Panduan Pengujian Manual Kiosk & Gate

Panduan ini membantu pengujian manual di Microsoft Edge atau Google Chrome pada **environment lokal dengan database uji terisolasi**. Panduan dibuat dari pemeriksaan `FINAL-PHASE-2-KIOSK-GATE-TEST-REPORT.md` dan source route, FormRequest, controller, serta Blade Kiosk/Gate.

**Belum ada pengujian yang dijalankan melalui panduan ini.** Semua status di bawah adalah kriteria untuk diisi oleh pelaksana, bukan hasil PASS yang sudah diperoleh. Jangan jalankan submission pada production atau database bersama.

## 1. Peta route dan urutan alur

| Alur | Route | Akses | Efek utama |
|---|---|---|---|
| Kiosk | `GET /` | Publik | Menampilkan formulir dan meminta daftar pegawai secara asynchronous saat diperlukan. |
| Daftar pegawai Kiosk | `GET /kiosk/employees` | Publik, throttle | Mengembalikan daftar pegawai aktif. |
| Kirim pendaftaran Kiosk | `POST /kiosk` | Publik, throttle | Membuat kunjungan **pending**, riwayat awal, menyimpan foto bila dikirim, lalu mengembalikan token badge QR. |
| Badge Kiosk | `GET /badge/{token}` | Publik dengan token | Menampilkan badge dari token QR masuk. Simpan token sebagai rahasia uji; jangan kirim ke laporan. |
| Form Gate | `GET /gate/form` | Publik | Menampilkan form pendaftaran melalui Gate. |
| Kirim pendaftaran Gate | `POST /gate/form` | Publik, throttle | Membuat kunjungan **active**, waktu check-in, dan GateLog arah masuk. Dapat memicu pengiriman barcode checkout melalui integrasi WhatsApp. |
| Halaman pass checkout | `GET /gate/pass/{token}` | Publik dengan token | Menampilkan barcode checkout. Token checkout berbeda dari QR badge masuk. |
| Scanner Gate | `GET /gate/scanner` | Login + email terverifikasi | Memuat kamera scanner, input manual, dan QR uji terakhir bila tersedia. |
| Proses scan | `POST /gate/scanner` | Login + email terverifikasi + hak receptionist/admin, throttle | QR badge mengubah pending/waiting menjadi active; checkout token mengubah active menjadi completed dan hanya berlaku sekali. Mencatat GateLog. |
| Aktivitas scanner | `GET /gate/scanner/activities` | Login + email terverifikasi + hak receptionist/admin | Membaca aktivitas Gate; diperbarui berkala. |

Urutan yang disarankan:

1. Jalankan build lokal, server lokal, dan **database development khusus uji** yang boleh menerima record sintetis. Pastikan `.env` lokal tidak menunjuk ke Aiven/production. Panduan ini tidak menyuruh mengubah `.env` atau menjalankan migration.
2. Siapkan browser dan DevTools sesuai bagian 2.
3. Jalankan skenario aman tanpa submission terlebih dahulu.
4. Jalankan kamera tanpa mengirim form.
5. Hanya jika database dan integrasi eksternal sudah dipastikan terisolasi, jalankan skenario pendaftaran sintetis.
6. Untuk scanner check-in, gunakan badge dari pendaftaran Kiosk sintetis yang masih pending. Untuk scanner check-out, gunakan checkout QR/token dari pendaftaran Gate lokal atau kartu QR uji yang tampil di halaman scanner. Jangan memakai token produksi.
7. Setelah selesai, minta pengelola environment membersihkan record sintetis sesuai prosedur lokal. Jangan menghapus record sendiri dari aplikasi kecuali ada prosedur dan wewenang yang jelas.

> **Penting untuk Gate Form:** mendaftar melalui `/gate/form` langsung membuat status `active` dan GateLog masuk. Itu bukan skenario check-in scanner; record tersebut cocok untuk menguji checkout. Untuk check-in scanner, gunakan kunjungan pending dari Kiosk.

## 2. Persiapan Edge/Chrome dan bukti yang aman

1. Buka hanya origin lokal yang disediakan tim, misalnya `http://127.0.0.1:8000`. Jangan gunakan URL production.
2. Untuk kamera, gunakan `localhost`/`127.0.0.1` atau HTTPS. Browser biasanya menolak kamera pada HTTP non-local.
3. Buka DevTools dengan **F12**. Pilih **Console** dan **Network**. Di Network, centang **Preserve log**, pilih **Fetch/XHR**, lalu kosongkan log sebelum setiap skenario.
4. Untuk respons dokumen/asset, ubah Network ke **All**. Klik satu request untuk melihat **Headers → Status Code**, **Preview** atau **Response**. Jangan salin Request Headers/Cookies.
5. Hapus filter Console dan tampilkan level **Errors**. PASS berarti tidak ada error baru yang terkait skenario; pesan warning yang sudah ada dicatat terpisah, jangan otomatis dianggap kegagalan.
6. Tandai ukuran layar: desktop, lalu **Device Toolbar** dengan lebar sekitar `390 px`. Pastikan form dan tombol terlihat tanpa scroll horizontal yang tidak semestinya.
7. Izin kamera: klik ikon kamera di kiri address bar atau buka **Site settings → Camera**. Untuk uji izin, gunakan **Allow**, lalu ulangi terpisah dengan **Block**. Kembalikan ke pengaturan semula setelah pengujian.
8. Indikator kamera aktif biasanya terlihat sebagai ikon kamera di address bar/tab atau indikator privasi OS. Setelah kamera dihentikan, indikator harus padam dan preview berhenti. Periksa juga bahwa tidak ada indikator kamera setelah navigasi/menutup tab.

Saat mencatat bukti, cukup simpan nama route, status HTTP, waktu, pesan error yang sudah disanitasi, browser, dan viewport. **Jangan** membagikan Cookie, CSRF token, QR/barcode token, NIK, nomor telepon, nama tamu, foto, atau screenshot yang memuat data tersebut.

## 3. Data sintetis dan batas aman

Gunakan nilai fiktif berikut hanya pada database lokal terisolasi:

| Field | Contoh sintetis |
|---|---|
| Nama | `Uji Kiosk 01` atau `Uji Gate 01` |
| NIK Gate | `0000000000000000` (16 digit sintetis untuk menguji validasi format, bukan identitas sungguhan) |
| Instansi | `Instansi Uji Lokal` |
| Pegawai/dituju | Pilih pegawai uji yang memang tersedia di database lokal; jika tidak ada, jangan memasukkan pegawai nyata. Field Kiosk pegawai opsional. |
| Keperluan | `Pengujian lokal, bukan kunjungan nyata` |
| Nomor telepon | Gunakan nomor yang dikuasai tim uji atau nomor sandbox. Jangan pakai nomor acak: integrasi notifikasi dapat mengirim pesan ke pemilik nomor. |
| Foto | Foto dinding/objek uji tanpa orang atau dokumen. Jangan simpan atau bagikan foto pengunjung. |

**Tidak aman untuk submission** jika Anda belum memastikan database lokal terisolasi, provider WhatsApp tidak menghubungi pihak luar, atau pengelola belum mengizinkan pembuatan record uji. Dalam kondisi itu, lakukan hanya skenario aman di bagian 4 dan tandai skenario yang lain **NOT TESTED**.

## 4. Skenario aman tanpa submission

### 4.1 Muat awal Kiosk dan buka/tutup form

**Langkah**

1. Buka `GET /`.
2. Periksa halaman awal dan Console.
3. Buka form pendaftaran, tunggu daftar pegawai selesai dimuat, lalu tutup form tanpa mengirim.
4. Di Network → Fetch/XHR periksa request `/kiosk/employees` jika dipicu.

**Hasil yang diharapkan**

- Halaman Kiosk termuat dan kontrol dapat digunakan.
- Request pegawai, bila berjalan, berstatus `200` dengan respons JSON; jika gagal, UI menampilkan fallback yang dapat dipahami.
- Membuka/menutup form tidak membuat request `POST /kiosk`.
- Kamera belum aktif sebelum form dibuka; saat form dibuka, implementasi dapat meminta kamera otomatis. Lanjutkan pengujian lifecycle di 4.2.

**PASS**: kondisi di atas terpenuhi, tidak ada error Console baru, dan tidak ada POST pendaftaran. **FAIL**: halaman/error JavaScript menghalangi form, request pegawai gagal tanpa fallback yang tampak, atau kamera tertinggal aktif setelah form ditutup (catat temuan; jangan simpulkan akar sebab hanya dari gejala). **NOT TESTED**: browser/route tidak dapat dibuka.

### 4.2 Validasi client-side Kiosk tanpa submit

**Langkah**

1. Buka form, biarkan field wajib kosong, lalu tekan tombol pendaftaran sekali.
2. Isi nomor telepon dengan teks huruf atau terlalu pendek, lalu coba lanjutkan.
3. Pastikan persetujuan/consent belum dicentang dan coba lanjutkan.
4. Periksa Network → Fetch/XHR setelah setiap percobaan.

**Hasil yang diharapkan**: browser/form memberi pesan validasi dan tidak mengirim POST selama field wajib belum valid. Server tetap menjadi sumber validasi akhir pada skenario submission terisolasi.

**PASS**: validasi mencegah request dan menunjukkan field/masalah yang perlu diperbaiki. **FAIL**: POST `/kiosk` terkirim saat input required kosong/invalid, atau feedback tidak dapat ditemukan. **NOT TESTED**: form tidak tersedia.

### 4.3 Kiosk camera lifecycle tanpa submit

**Langkah**

1. Dengan form terbuka, izinkan kamera bila browser meminta izin.
2. Pastikan video preview muncul; ambil foto uji, lalu pastikan preview hasil foto terlihat.
3. Pilih ambil ulang dan pastikan kamera dapat diaktifkan lagi.
4. Tutup/navigasikan dari halaman saat kamera aktif. Ulangi sekali dengan izin **Block**.

**Hasil yang diharapkan**: video hanya tampak ketika kamera aktif; setelah capture atau meninggalkan halaman, indikator kamera padam. Saat izin ditolak, pesan kegagalan muncul dan tidak ada POST form.

**PASS**: preview, capture, retake, dan cleanup sesuai; deny menampilkan feedback. **FAIL**: stream/indikator tetap aktif setelah meninggalkan halaman, kontrol macet, atau error menghalangi penggunaan yang aman. **NOT TESTED**: perangkat tidak memiliki kamera atau izin tidak dapat diberikan; catat alasan.

### 4.4 Gate Form validasi dan kamera tanpa submit

**Langkah**

1. Buka `GET /gate/form` dan periksa halaman/Console.
2. Tekan **Daftar Kedatangan** saat kosong; pastikan feedback muncul dan tidak ada POST `/gate/form`.
3. Isi nilai uji sementara di browser: NIK terlalu pendek, nomor telepon tidak valid, atau consent tidak dicentang. Coba submit setiap kondisi, tetapi jangan memperbaikinya sampai mengirim.
4. Uji izin kamera Allow: tekan **Nyalakan Kamera**, capture, lalu **Ulangi**. Tutup/navigasikan ketika kamera aktif dan cek indikator. Ulangi dengan izin Block.

**Hasil yang diharapkan**: field required, format NIK 16 digit, telepon, dan consent ditandai; tidak ada POST selama invalid. Foto bersifat opsional untuk Gate Form. Kamera dimulai atas tindakan pengguna, berhenti setelah capture dan saat meninggalkan halaman. Source saat ini menangkap kegagalan saat retake tanpa feedback khusus; jika itu terjadi, catat sebagai temuan teramati, jangan abaikan.

**PASS**: validasi menghentikan request invalid dan lifecycle kamera sesuai. **FAIL**: POST terkirim untuk input invalid, halaman macet, atau stream tidak berhenti. **NOT TESTED**: perangkat/izin tidak tersedia.

### 4.5 Gate Scanner: load, izin, tombol dan stop (tanpa memindai kode)

**Langkah**

1. Login secara manual memakai akun **development** yang sah dan berhak receptionist/admin; buka `GET /gate/scanner`.
2. Periksa Network → All untuk script `html5-qrcode` dari CDN. Jangan memasukkan token.
3. Uji kamera Allow; bila tidak auto-start, tekan **Mulai Kamera**. Pastikan preview terlihat.
4. Tekan **Hentikan**, lalu cek indikator kamera. Ulangi dengan izin Block dan pastikan input manual masih tampil.
5. Navigasikan ke halaman lokal lain atau tutup tab; cek indikator browser/OS.

**Hasil yang diharapkan**: halaman memerlukan login dan role sesuai; script scanner berhasil dimuat agar fitur kamera tersedia. Tombol stop mematikan preview/indikator. Input manual tetap tampak jika kamera tidak tersedia. Source report mencatat cleanup `pagehide` belum terlihat; hasil penutupan halaman harus dicatat berdasarkan pengamatan.

**PASS**: halaman dapat diakses dengan role sah, load scanner tidak menghasilkan error yang menghalangi kontrol, tombol start/stop bekerja, dan kamera berhenti. **FAIL**: akses tanpa otorisasi berhasil, kontrol tidak bekerja, script gagal sehingga UI tidak memberi alternatif yang dapat dipakai, atau kamera tetap aktif. **NOT TESTED**: akun lokal/izin/browser tidak tersedia.

## 5. Skenario yang membuat record atau mengubah status

Jalankan hanya setelah seluruh prasyarat ini terpenuhi: target adalah localhost, database lokal sudah dipastikan khusus uji dan boleh menerima data, akun/operator development sah tersedia, serta pengiriman WhatsApp dinonaktifkan atau diarahkan ke sandbox/nomor tim uji. Jika satu saja tidak terpenuhi, tandai **NOT TESTED**. Jangan menguji di production.

### 5.1 Pendaftaran Kiosk sintetis dan badge QR

**Data minimum**: nama sintetis, nomor uji yang dikuasai tim/sandbox, instansi sintetis, keperluan, jenis kunjungan (misalnya “Menemui Pegawai”), persetujuan, serta foto objek uji jika UI mensyaratkan foto. Pegawai tujuan boleh kosong menurut validasi server; bila memilih pegawai, pilih hanya pegawai uji lokal.

**Langkah**

1. Buka form di `GET /`, isi nilai sintetis dan consent. Untuk foto gunakan objek kosong/dinding, bukan wajah atau dokumen.
2. Tekan **Daftar** satu kali. Tunggu hasil; jangan klik ulang bila respons lambat atau status belum pasti.
3. Di Network → Fetch/XHR pilih `POST /kiosk`; lihat **Status Code** dan **Response/Preview** tanpa menyalin payload/token.
4. Jika sukses, pastikan pesan sukses dan badge/QR dapat dibuka. Jangan menaruh URL/token badge di laporan.

**Hasil yang diharapkan**: POST mendapat `2xx` JSON sukses; kunjungan sintetis dibuat berstatus awal **pending**, token badge QR dikembalikan, dan foto tersimpan bila dikirim. Ini menciptakan record dan kemungkinan antrean notifikasi; jangan mengulang submission jika respons tidak jelas. Periksa record lewat UI lokal yang berwenang, bukan database production.

**PASS**: satu submission menghasilkan satu record dan badge valid terbuka pada origin lokal; tidak ada PII/token pada bukti. **FAIL**: server menyatakan sukses tanpa hasil yang sesuai, duplikasi tercipta dari satu klik, atau error baru muncul. **NOT TESTED**: isolasi DB/integrasi eksternal belum dapat dipastikan atau tidak ada izin membuat data uji.

### 5.2 Gate Form sintetis

**Data minimum**: nama sintetis, NIK uji 16 digit (contoh sintaksis `0000000000000000`), instansi/keperluan/nama pegawai yang dituju sintetis, nomor milik tim uji atau sandbox, dan consent. Foto opsional.

**Langkah**

1. Buka `GET /gate/form`, isi data sintetis dan centang consent.
2. Pastikan provider pesan tidak mengirim ke nomor orang lain; kirim satu kali saja.
3. Periksa `POST /gate/form` pada Network → Fetch/XHR: status, `Content-Type`, dan teks hasil yang disanitasi.
4. Catat respons dan waktu check-in yang ditampilkan. Jangan membagikan nomor, NIK, token, atau URL pass.

**Hasil yang diharapkan**: response `2xx` JSON; record langsung berstatus **active**, memiliki waktu check-in dan GateLog arah masuk. Pendaftaran ini tidak membuktikan scan masuk karena check-in sudah tercatat pada saat form dikirim. Barcode checkout dapat dikirim melalui WhatsApp sesuai konfigurasi environment.

**PASS**: hasil yang terlihat sesuai dan tepat satu record uji dibuat. **FAIL**: respons sukses namun status/konfirmasi tidak sesuai, duplikasi, atau error Console/Network terkait. **NOT TESTED**: belum ada sandbox/nomor aman atau DB lokal terisolasi.

### 5.3 QR scanner — check-in kunjungan Kiosk

**Prasyarat data**: satu kunjungan Kiosk sintetis dengan status **pending** dan badge QR masuknya. Jangan gunakan data Kiosk lama/produksi. Gunakan layar perangkat kedua untuk membuka badge lokal atau cetakan uji; jaga token dari screenshot/laporan.

**Langkah**

1. Login sebagai operator berhak dan buka `GET /gate/scanner`.
2. Aktifkan kamera atau pilih input manual yang memang disediakan. Untuk input manual, salin token hanya ke kolom halaman lokal; jangan tampilkan atau catat nilainya.
3. Pindai badge Kiosk sekali. Tunggu hasil sebelum mencoba lagi.
4. Periksa `POST /gate/scanner` di Network: status, response JSON `status/title/message` tanpa menyalin token atau data pengunjung. Periksa aktivitas terbaru pada UI scanner.
5. Muat tampilan antrean/operator yang berwenang dan pastikan status berubah menjadi aktif/sedang di dalam.

**Hasil yang diharapkan**: satu scan valid memberi `2xx` sukses, transisi **pending → active**, waktu check-in terisi, dan satu GateLog arah masuk. Scan ulang badge yang sama seharusnya memberi warning/status tidak dapat check-in lagi (umumnya `422`) tanpa membuat GateLog masuk kedua.

**PASS**: transisi dan satu log tercatat; scan ulang tidak menggandakan transisi/log. **FAIL**: status berubah tidak sesuai, request sukses tanpa aktivitas yang sesuai, atau ada duplikasi. **NOT TESTED**: tidak ada kunjungan pending uji, role sah, atau kamera/token uji.

### 5.4 QR scanner — check-out

**Prasyarat data**: satu kunjungan Gate sintetis yang aktif dan barcode checkout-nya. Sumber yang mungkin: pass lokal dari Gate Form melalui sandbox, atau kartu “kunjungan terbaru”/QR uji pada halaman scanner jika tersedia. Jangan gunakan badge masuk Kiosk untuk skenario checkout; tokennya berbeda. Jika QR tidak tersedia dan provider WhatsApp tidak aman, jangan lanjut.

**Langkah**

1. Login operator sah dan buka `GET /gate/scanner`.
2. Pindai checkout QR uji satu kali, atau tempel token checkout uji pada input manual tanpa menyalinnya ke bukti.
3. Periksa `POST /gate/scanner`, status dan respons JSON yang disanitasi.
4. Periksa antrean/aktivitas Gate lokal: status kunjungan dan waktu keluar.
5. Ulangi scan token checkout yang sama hanya untuk menguji penolakan pemakaian ulang.

**Hasil yang diharapkan**: scan pertama memberi `2xx` sukses, transisi **active → completed**, waktu check-out terisi, `checkout_used_at` ditandai, dan satu GateLog arah keluar. Scan kedua memberi respons penolakan (umumnya `422`) karena token satu kali; tidak ada log keluar kedua.

**PASS**: hasil pertama sesuai dan pemakaian ulang ditolak tanpa duplikasi. **FAIL**: checkout tidak mengubah status/waktu, token bekas sukses lagi, atau log ganda. **NOT TESTED**: data aktif/token checkout lokal yang aman tidak tersedia.

### 5.5 QR tidak dikenal dan status tidak sesuai

Lakukan hanya dengan input QR sintetis yang bukan token orang lain. Contoh masukkan teks acak `KODE-UJI-TIDAK-TERDAFTAR` pada input manual.

**Langkah**: submit kode sekali; periksa `POST /gate/scanner`, UI, serta status kunjungan uji. Jangan memodifikasi token record lain.

**Hasil yang diharapkan**: kode tidak dikenal mendapat `404` JSON error yang dapat dipahami dan tidak membuat GateLog/transisi. Untuk uji status tak sesuai, pilih hanya record uji yang sengaja berada pada status terminal melalui skenario sah yang telah disiapkan; jangan ubah record lewat database.

**PASS**: error ditampilkan dan tidak ada perubahan status/log. **FAIL**: token tak dikenal mengubah data, UI diam tanpa feedback, atau error tak tertangani. **NOT TESTED**: tidak tersedia record sintetis dengan status terkait.

## 6. Pemeriksaan respons, Console, kamera dan tampilan

Untuk setiap langkah yang mengirim request:

- **Kiosk GET**: `GET /` diharapkan `200`; `/kiosk/employees` bila dipanggil diharapkan `200` JSON.
- **Gate Form GET**: `GET /gate/form` diharapkan `200`.
- **Scanner GET**: pengguna sah/terverifikasi dengan role sesuai diharapkan mendapat `200`. Pengguna tanpa sesi dapat diarahkan ke login; role yang tak berhak harus ditolak.
- **Kiosk POST valid**: aplikasi menggunakan response JSON sukses `2xx`. Validasi ditolak harus menampilkan feedback; jangan mengulang jika response server hilang atau 5xx sebelum status record diperiksa.
- **Gate Form POST valid**: `2xx` JSON. Validasi gagal harus menampilkan pesan; uji ini saja tidak boleh diteruskan dengan input valid jika sedang di skenario tanpa submission.
- **Scanner POST**: scan valid `2xx`; QR tak dikenal `404`; token bekas atau status tak sesuai umumnya `422`. Cocokkan JSON/UI dan pastikan status/log tidak terduplikasi.
- Jika request menampilkan `419`, `500`, atau status server lain yang tidak diharapkan, hentikan submission. Catat status, waktu, route, dan pesan aman; jangan retry membabi buta.
- **Console**: catat error baru beserta route dan langkah pemicunya. Jangan salin object yang mungkin berisi payload.
- **Network**: catat method, path tanpa query/token, status, dan apakah response JSON atau HTML. Jangan bagikan tab Headers atau request payload.
- **Kamera**: catat apakah permission prompt muncul, preview aktif, indikator kamera menyala/padam setelah stop/navigasi, dan pesan saat Block. Jangan rekam foto.
- **Responsive**: ulangi paling tidak initial load, form, validasi, kontrol kamera, dan scanner pada desktop serta viewport sekitar 390 px. Pastikan field/tombol tidak terpotong dan tidak ada overflow horizontal tak terduga.

## 7. Lembar hasil untuk diisi pelaksana

| Skenario | Status (PASS/FAIL/NOT TESTED) | Bukti aman: route/status/waktu | Catatan |
|---|---|---|---|
| Kiosk initial load, pegawai, buka/tutup |  |  |  |
| Validasi Kiosk tanpa POST |  |  |  |
| Kamera Kiosk allow/capture/retake/stop |  |  |  |
| Kiosk POST sintetis + badge |  |  |  |
| Gate Form validasi tanpa POST |  |  |  |
| Kamera Gate Form allow/capture/retake/stop |  |  |  |
| Gate Form POST sintetis |  |  |  |
| Scanner load, CDN, izin dan tombol stop |  |  |  |
| Scanner check-in dari badge pending |  |  |  |
| Scanner check-out dari checkout token aktif |  |  |  |
| QR tak dikenal/pemakaian ulang |  |  |  |
| Responsive desktop dan 390 px |  |  |  |

Status akhir hanya **PASS** bila semua skenario yang diwajibkan dan relevan sudah benar-benar dijalankan pada environment lokal yang terisolasi tanpa kegagalan. Gunakan **PASS WITH LIMITATIONS** bila sebagian skenario memang belum dapat diuji, sertai daftar keterbatasannya. Gunakan **FAIL** bila ada kriteria FAIL. Jangan mengubah `NOT TESTED` menjadi PASS berdasarkan source review saja.

## 8. Dasar pemeriksaan dan batasan

Panduan ini memeriksa implementasi route pada `routes/web.php`, validasi pada `StoreKioskVisitRequest` dan `StoreGateVisitRequest`, alur pembuatan kunjungan di `KioskController`/`GateController`, transisi status di `VisitStatusService`, serta interaksi pada Blade Kiosk, Gate Form, dan Gate Scanner. Laporan fase 2 sebelumnya menandai seluruh browser runtime, kamera, submission, QR, Console, dan Network sebagai **NOT TESTED**; karena itu dokumen ini hanya memberi prosedur dan kriteria, bukan hasil pengujian.

Tidak ada source code aplikasi, database, migration, `.env`, akun, atau deployment yang diubah oleh panduan ini. Skenario yang menulis record atau mengubah status memerlukan persetujuan operasional dan database uji lokal yang terisolasi.
