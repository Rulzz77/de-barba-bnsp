# De Barba – BNSP Analisis Program

Versi proyek De Barba yang berdiri sendiri untuk latihan dan persiapan asesmen skema Analisis Program. Repository ini terpisah dari Rulzz77/barbershop-web; perubahan di sini tidak mengubah proyek utama.

## Ruang lingkup

- Autentikasi admin dan pelanggan.
- CRUD layanan dan barber.
- Booking pelanggan dengan kalkulasi harga/durasi di server.
- Validasi jam operasional dan bentrokan jadwal.
- Pengelolaan status booking oleh admin.
- Dashboard dan laporan pendapatan transaksi selesai.
- Dokumen analisis kebutuhan, UML, ERD, pemetaan kompetensi, dan rencana tes.

Fitur AI, Midtrans, OTP, Google Login, QR check-in, loyalty, notifikasi, keluhan, dan galeri tidak disertakan pada versi asesmen minimal ini.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL 8+
- Blade + Bootstrap 5
- PHPUnit 12

## Menjalankan di Laragon

1. Buat database MySQL bernama de_barba_bnsp.
2. Salin .env.example menjadi .env.
3. Sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD.
4. Jalankan perintah berikut di terminal folder proyek:

~~~bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
~~~

5. Buka http://127.0.0.1:8000.

## Akun demo setelah seeding

| Role | Email | Password |
|---|---|---|
| Admin | admin@debarba.test | password123 |
| Pelanggan | customer@debarba.test | password123 |

Akun demo hanya untuk lingkungan lokal. Ganti/hapus sebelum deployment publik.

## Pengujian

Jalankan:

~~~bash
php artisan test
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
composer validate --no-check-publish --no-check-lock
~~~

Pull request dan push ke branch utama menjalankan workflow GitHub Actions untuk validasi Composer dan seluruh test menggunakan PHP 8.3 serta SQLite in-memory.

## Struktur dokumen

- docs/01-analisis-kebutuhan.md – latar belakang, aktor, kebutuhan dan batasan.
- docs/02-perancangan-sistem.md – Use Case, sequence, state, komponen.
- docs/03-desain-database.md – ERD, relasi dan integritas.
- database/sql/reporting_queries.sql – contoh query JOIN, agregasi, dan laporan.
- docs/04-pemetaan-kompetensi-bnsp.md – pemetaan 10 unit kompetensi ke bukti proyek.
- docs/05-rencana-pengujian.md – kasus tes, debugging, profiling dan skalabilitas.
- evidence/ – tempat menyimpan bukti asli setelah pengujian.

## Catatan asesmen

Dokumen ini merupakan rancangan pendukung proyek berdasarkan daftar kompetensi dan contoh dokumen yang dibagikan. Konfirmasi format akhir, tema, dan bukti yang diterima kepada asesor/LSP. Pemetaan kompetensi tidak menyatakan bahwa hasil asesmen sudah disetujui atau kompetensi telah dinyatakan lulus.
