<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Buku Tamu Digital Pelindo

Gunakan PHP 8.2 dengan `pdo_sqlite` aktif, Composer, dan Node.js. Dari folder proyek, jalankan `composer install`, `npm ci`, dan `npm run build`. Jalankan `php artisan serve` setelah menyiapkan konfigurasi Laravel lokal dan memastikan koneksi database menunjuk ke lingkungan pengembangan yang terisolasi.

- **Test otomatis.** Jalankan `php artisan test` dengan `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, dan `DB_URL=` kosong. Konfigurasi bawaan PHPUnit ada di `phpunit.xml`. Pastikan tidak ada cache konfigurasi atau variabel proses yang mengarahkan test ke database lain.
- **QA browser.** Gunakan SQLite terpisah berbentuk file dan data sintetis. Periksa formulir Kiosk dan Gate, filter dan modal petugas, serta alur pemeriksaan hingga checkout. Ulangi pada viewport mobile dan desktop.
- **Lighthouse lokal.** Gunakan aset hasil build dan bandingkan halaman, data, serta preset perangkat yang sama. Catat apakah HTML dan CSS dikompresi. Pengukuran sebelumnya memakai server QA lokal dengan gzip untuk HTML dan CSS, jadi gunakan konfigurasi transfer yang setara saat membandingkan skor.

Simpan kredensial dan catatan operasional internal di lokasi privat.

**Manajemen Divisi (7 Desember 2026).** Pada database lokal yang sudah dipastikan terisolasi, jalankan migration untuk tabel `departments`. Admin dapat menambah divisi dari sidebar **Manajemen Divisi**. Pilihan pada form Pegawai memuat nama yang ditambahkan dan nama dari data pegawai lama.

Admin dapat mencari divisi, melihat jumlah pegawai, dan mengubah nama divisi beserta penetapan pegawainya. Aksi **Edit** dan **Nonaktifkan** juga tersedia untuk nama yang berasal dari data pegawai lama. **Hapus Divisi** tersedia di halaman edit setelah semua pegawai dipindahkan.

Migration berikutnya menambahkan status aktif pada divisi. Divisi nonaktif tetap tercatat di data pegawai yang sudah menggunakannya, tetapi hanya divisi aktif yang dapat dipilih untuk penetapan baru.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Akses petugas dan laporan

Checkpoint 8 Desember 2026. Admin dapat mengelola semua fitur dan mengunduh ekspor lengkap dari kedua menu laporan. Resepsionis menangani pendaftaran Buku Tamu/Kiosk, dapat melihat daftar Pegawai, dan dapat mengunduh rekap Buku Tamu. Security menangani kunjungan Gate dan dapat mengunduh rekap Gate. Riwayat status dan dashboard petugas mengikuti sumber kunjungan masing-masing. Daftar Hitam tersedia untuk dilihat petugas. Alasan dan pengelolaannya khusus Admin.

QR tamu Kiosk dapat dicatat oleh Security di Scan Gate setelah statusnya aktif. Catatan scan masuk hanya dibuat satu kali dan terlihat di aktivitas scanner. Laporan Gate berisi kunjungan yang didaftarkan lewat Form Gate.

Skema database perlu mendukung nilai `security` pada kolom `users.role` sebelum Admin dapat menyimpan akun dengan peran tersebut. Migration `2026_12_08_000001_add_security_role_to_users_table.php` menyediakan perubahan skema itu.
