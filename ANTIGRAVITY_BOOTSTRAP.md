# Antigravity Bootstrap — Buku Tamu Digital

Gunakan instruksi ini saat memulai sesi Antigravity Extension di VS Code pada workspace Buku Tamu Digital.

## Instruksi awal

1. Baca seluruh [`MASTER_PROJECT_MEMORY.md`](MASTER_PROJECT_MEMORY.md) terlebih dahulu.
2. Baca dokumen pendukung yang relevan dari tautan dalam master memory, termasuk laporan fase dan laporan FINAL PHASE pengujian.
3. Baca seluruh [`HANDOFF-CODEX-ANTIGRAVITY.md`](HANDOFF-CODEX-ANTIGRAVITY.md) sebagai referensi historis. Jangan menganggap nilai commit/status atau keputusan di dalamnya otomatis masih aktual.
4. Verifikasi repository yang benar-benar terbuka di VS Code. Periksa `git status --short`, `git status -sb`, `git log -5 --oneline --decorate`, `git diff`, `git diff --cached`, serta untracked files. Jangan membuang, menimpa, stash, reset, clean, atau checkout paksa perubahan pengguna.
5. Cocokkan dokumentasi dengan source code, schema/migration yang tersedia, route dan middleware, Git, hasil tes aktual, serta konfigurasi deployment yang dapat dibuktikan. Jangan mengakses database production atau menampilkan secret.
6. Petakan alur yang akan dibahas dari route → authorization → controller/request → service/model/schema → Blade/JavaScript sebelum menyimpulkan akar masalah.
7. Buat laporan pemahaman singkat yang memisahkan fakta **VERIFIED**, **REPORTED**, **HISTORICAL**, **STATIC AUDIT**, **MANUAL GUIDE**, **NOT TESTED**, **BLOCKED**, **ASSUMED**, dan **UNKNOWN**. Sebutkan perbedaan antara dokumentasi lama dan kondisi repository terbaru.
8. Setelah laporan pemahaman, **tunggu instruksi pengguna berikutnya sebelum mengubah source code, konfigurasi, database, atau dokumen lain**. Pembuatan/pembaruan dokumen hanya dilakukan jika diminta dengan scope yang jelas.

## Batas kerja tetap

- Pertahankan Laravel Blade/Vite, identitas visual Pelindo, alur bisnis, middleware, autentikasi, otorisasi, serta data pribadi.
- Jangan migrasi framework, mengganti database, menjalankan migration production, mengubah `.env`/credentials, menghapus data, menjalankan restore/retention, commit, push atau deploy tanpa instruksi eksplisit.
- Jangan arahkan test mutasi ke Aiven production; gunakan database test terisolasi.
- Jangan menyatakan browser/Lighthouse/runtime lulus berdasarkan source audit atau panduan manual.
- Setelah pekerjaan yang telah diotorisasi, validasi relevan, tinjau diff, dan laporkan file, hasil, keterbatasan, serta status commit/push/deployment secara faktual.

## Status transfer pada checkpoint memory

Master memory dibuat 27 November 2026. Kondisi saat audit: branch `main`, HEAD `7da5563`, sama dengan `origin/main`; working tree memiliki perubahan lokal/untracked yang dirinci di master memory. Fase laporan terakhir PHASE 5B.5, tetapi browser testing Kiosk/Gate masih belum dilakukan. Status deployment tidak diketahui. **Antigravity wajib memverifikasi ulang semuanya pada saat mulai bekerja.**
