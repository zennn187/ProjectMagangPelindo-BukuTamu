# PHASE 5B — Mobile Performance Investigation

Tanggal: 26 November 2026  
Branch: `main` (tracking `origin/main`)  
Status: **INVESTIGATION COMPLETE**

## Lingkup dan bukti

Baseline yang diberikan untuk `/dashboard`: mobile Performance 82, FCP 3.4 s, LCP 3.7 s, TBT 30 ms, CLS 0, Speed Index 3.4 s; desktop Performance 99, FCP 0.7 s, LCP 0.8 s, TBT 0 ms, CLS 0, Speed Index 0.8 s. Angka ini dicatat sebagai baseline pengguna, bukan pengukuran ulang.

Pemeriksaan ini statis pada source dan artefak build. Chrome/Edge/Chromium, Lighthouse, Playwright, dan sesi browser tidak tersedia. Karena itu elemen LCP aktual, request waterfall, CSS/JS Coverage, long-task attribution, dan response cache header runtime belum dapat dipastikan.

Working tree saat mulai sudah berisi perubahan PHASE 5A/test/laporan yang belum di-commit. Pada investigasi ini tidak ada perubahan source atau konfigurasi; file laporan ini satu-satunya file baru.

## Temuan dan bukti teknis

### LCP dan render awal

**Elemen LCP aktual belum teridentifikasi.** Tanpa Lighthouse/Performance trace, tidak bisa dipastikan kandidatnya logo splash, judul, kartu statistik, chart, atau elemen lain.

Kandidat utama yang perlu diuji lebih dahulu adalah splash pada `resources/views/components/splash.blade.php`:

- Overlay menutupi viewport dengan posisi fixed dan z-index sangat tinggi; berisi logo Pelindo serta teks.
- Pada kunjungan pertama per tab, script menunggu event `load`; durasi minimum terlihat 1.2 detik (250 ms untuk reduced motion), lalu menunggu 180 ms dan sekitar 550 ms sebelum menghapus overlay.
- Ini jelas menunda reveal visual dashboard; tetapi tanpa trace, splash tidak dapat dinyatakan sebagai elemen LCP atau penyebab pasti LCP 3.7 s.
- Logo splash `logo_pelindo_transparan_HD.png` berukuran 42,359 byte. Layout operator juga memuat gambar logo itu di header mobile dan `logo_pelindo_aja.png` 11,283 byte di sidebar. Bytes request, dimensi runtime, dan prioritas gambar belum diukur.

Layout `resources/views/layouts/operator.blade.php` merender skeleton dashboard penuh pada route dashboard. Script menyembunyikannya saat `DOMContentLoaded`; elemen skeleton tetap berada di DOM. CSS/font di head, waktu parsing HTML, dan urutan `DOMContentLoaded` perlu dikorelasikan dengan trace.

Kesimpulan sementara: penyebab pasti lambatnya LCP **belum terbukti**. Hipotesis yang paling perlu diuji adalah splash/reveal, stylesheet/font render-blocking, dan TTFB server-rendered dashboard.

### Render-blocking dan font

- `@vite(['resources/css/app.css', 'resources/js/app.js'])` berada di `<head>` layout operator. CSS utama menjadi stylesheet render-blocking. Bundle lokal berukuran 100,534 byte raw / 17.31 KB gzip.
- Figtree dimuat sebagai stylesheet eksternal Bunny Fonts di `<head>`. Preconnect `crossorigin` sudah diterapkan pada PHASE 5A; stylesheet dengan `display=swap` tetap memerlukan request eksternal.
- Script tema inline di head bersifat synchronous, tetapi kecil dan mencegah tema berkedip. Jangan dihapus sebelum uji visual.
- PWA register memakai `defer`; app entry Vite memakai module script. Temuan Lighthouse render-blocking 850 ms konsisten dengan CSS/font, tetapi kontribusi waktu masing-masing belum terukur.

### CSS dan JavaScript

- `tailwind.config.js` memindai semua `resources/views/**/*.blade.php` dan `resources/js/**/*.js`. Hasilnya satu `app.css` lintas kiosk, gate, operator, dan admin. Ini sumber paling kuat untuk kemungkinan unused CSS 84 KiB pada dashboard. Nilai aktual selector unused membutuhkan Coverage.
- CSS app 100,534 byte raw / 17.31 KB gzip; dashboard juga punya CSS inline modal dan live toast di `resources/views/reception/dashboard.blade.php`.
- App JS adalah 62,920 byte raw / 22.18 KB gzip. Bundle memuat Alpine yang diperlukan untuk sidebar/theme, serta utilitas lintas halaman (toast/dialog, confirm, loading, skeleton, soft controls). Dashboard juga memiliki inline script besar untuk modal, aksi status, polling, tabel dan toast.
- Manifest menunjukkan `badge.js` (38,509 byte) adalah entry terpisah, bukan asset layout operator. Lenis (18,714 byte) adalah dynamic chunk; layout operator tidak memasang `data-lenis`. Keduanya bukan sumber awal dashboard menurut wiring source.
- Unused JavaScript 62 KiB dan 4 long tasks adalah baseline Lighthouse yang diberikan. Tanpa Coverage/Performance trace, tidak aman menyimpulkan seluruh bundle atau fungsi tertentu dapat dihapus. Axios sudah dilepas dari bundle global pada PHASE 5A.

### DOM dan komponen berat

- Chart PHASE 5A sudah membatasi SVG awal ke satu minggu aktif: hingga 7 × 60 = 420 circle. Minggu lain dibuat saat dipilih; tidak ada group minggu nonaktif dalam markup awal.
- `resources/views/components/dashboard-skeleton.blade.php` masih membuat 7 × 60 = 420 node titik placeholder, ditambah placeholder kartu, tabel, antrean, recent visits dan navigasi. Pada dashboard skeleton awal terlihat lalu diberi `hidden`; `hidden` tidak menghapus descendant DOM.
- Controller membatasi daftar kunjungan dan antrean masing-masing ke pagination 5 record; recent visits maksimal 5. Jadi temuan DOM bukan akibat mengambil seluruh tabel database.
- Ada pula SVG navigasi inline dan modal foto/detail tersembunyi. Jumlah node DOM aktual belum dihitung dari HTML response/browser.

### Gambar

- Image delivery 83 KiB belum dapat dipetakan ke request. Aset logo lokal yang dirujuk operator berukuran 42,359 byte dan 11,283 byte; foto tabel adalah response privat dari database dan ukuran aktualnya tidak diperiksa.
- Thumbnail tabel sudah memakai `loading="lazy"` dan `decoding="async"` dari PHASE 5A. Modal foto baru mengisi `src` saat diperlukan.
- Jangan lazy-load gambar yang nanti terbukti menjadi LCP. Jangan mengubah foto pengunjung menjadi aset publik/cache publik. Identitas logo harus dipertahankan.

### Cache lifetime dan document latency

- `vercel.json` menetapkan header keamanan dan routing `/build/(.*)`, `/images/(.*)`, serta aset PWA; tidak ada `Cache-Control` eksplisit di file tersebut.
- Nama asset Vite di manifest memakai hash. Ini membantu fingerprinting, tetapi tidak membuktikan response diberi `Cache-Control: immutable`.
- Middleware `SecurityHeaders` tidak menetapkan cache policy. Endpoint foto `VisitController` memberi cache privat satu jam; pertahankan proteksi itu. Service worker hanya precache offline page/icons dan mengambil navigation dengan `no-store`; `/build` tidak diprecache.
- Cache lifetime 266 KiB dari Lighthouse belum dapat dipetakan karena response headers runtime belum dilihat. Verifikasi `Cache-Control`, `Age`, `ETag`, dan status CDN per aset di Network/`curl -I`. Jangan menerapkan public immutable ke HTML dashboard, foto, atau PII.
- `VisitController@index` melakukan query pagination kunjungan, grouped counts, pagination antrean, grouped status antrean, serta agregasi bulanan yang dicache 300 detik; relasi employee juga dimuat. Cache miss bulanan dan kondisi filter/page dapat menambah query. Ini kandidat TTFB/document latency, khususnya jika DB remote/cold start, tetapi query time dan TTFB tidak diukur. `.env`/secret tidak dibaca.

## Rekomendasi berdasarkan prioritas dan risiko

| Prioritas | Rekomendasi | Risiko yang perlu dikendalikan |
| --- | --- | --- |
| P0 | Ambil trace Lighthouse mobile/desktop pada sesi dashboard sah: identifikasi LCP element, request chain, TTFB, long tasks, dan request gambar/font. | Kondisi harus sebanding dengan baseline (viewport, throttling, cache, autentikasi); jangan masukkan kredensial/PII dalam bukti. |
| P1 | Uji waktu splash dan skeleton secara terpisah; evaluasi reveal lebih cepat tanpa mengubah identitas visual atau menghilangkan feedback loading. | Potensi flash, tema salah, atau konten tampak sebelum siap; uji kunjungan pertama, session storage, load lambat, dan reduced motion. |
| P1 | Ukur TTFB, waktu/jumlah query, cold start, dan cache hit/miss sebelum optimasi controller. | Perubahan query/cache dapat membuat statistik basi atau memengaruhi filter/status; validasi data harus dipertahankan. |
| P1 | Petakan request image 83 KiB dan tentukan apakah logo, foto, atau resource lain; optimasi hanya aset yang terbukti. | Logo dapat kehilangan kualitas/identitas; foto privat berisiko bocor bila cache/public policy salah. Jangan lazy-load LCP image. |
| P2 | Coverage CSS pada dashboard dan semua halaman operator; evaluasi CSS per entry hanya jika seluruh class shared/dinamis terinventarisasi. | Utility Blade dinamis dapat hilang; risiko tampilan tema/responsive pada halaman lain. Perlu visual regression. |
| P2 | Profilkan app bundle dan inline JS; pisahkan/lazy-load kode hanya jika tidak dibutuhkan pada initial dashboard. | Alpine/global API, confirm, form loader, polling, dan aksi operator dapat rusak bila pembagian tidak tepat. |
| P2 | Verifikasi cache header runtime terpisah untuk hashed build assets, font, logo, HTML, dan foto. | Policy salah dapat menyajikan asset lama atau menyimpan data privat. Service-worker cache dan HTTP/CDN cache berbeda. |
| P3 | Evaluasi pengurangan node skeleton; chart operasional tetap utuh. | Visual loading state berubah; uji responsive, accessibility, reduced motion, dan layout. |

## Rencana implementasi bertahap (belum dijalankan)

1. Rekam baseline trace yang konsisten dan simpan elemen LCP/waterfall.
2. Ukur TTFB/query, Coverage CSS/JS, bytes gambar/font, DOM count, dan tugas main-thread.
3. Pilih satu bottleneck terukur per perubahan; tidak melakukan rewrite massal.
4. Jalankan regression fungsi dashboard, chart/filter/status, autentikasi, tema, responsive, foto privat, console/network, serta accessibility.
5. Ukur Lighthouse ulang mobile dan desktop pada kondisi yang sama; laporkan angka aktual dan sisa risiko tanpa menjanjikan target.

## Kesimpulan

**INVESTIGATION COMPLETE.** Penyumbang source yang terverifikasi adalah reveal splash yang menunggu `load`, stylesheet CSS/font di critical path, CSS lintas halaman, JS global serta inline dashboard, dan 420 node skeleton placeholder tambahan. Namun elemen LCP aktual, kontribusi tiap request, cache response headers, DOM runtime count, dan 4 long tasks belum teratribusi karena browser/Lighthouse tidak tersedia. Tidak ada implementasi, build, test, migration, perubahan `.env`, akses database, commit, push, atau deployment dilakukan.
