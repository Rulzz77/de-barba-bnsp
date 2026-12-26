# De Barba – BNSP Analisis Program

Versi proyek De Barba yang berdiri sendiri untuk latihan dan persiapan asesmen skema Analisis Program. Repository ini **terpisah** dari `Rulzz77/barbershop-web`; tidak perlu mengubah atau menghapus apa pun dari proyek utama.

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

1. Buat database MySQL bernama `de_barba_bnsp`.
2. Salin `.env.example` menjadi `.env`.
3. Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
4. Jalankan perintah berikut di terminal folder proyek:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

5. Buka `http://127.0.0.1:8000`.

## Akun demo setelah seeding

| Role | Email | Password |
|---|---|---|
| Admin | `admin@debarba.test` | `password123` |
| Pelanggan | `customer@debarba.test` | `password123` |

Akun demo hanya untuk lingkungan lokal. Ganti/hapus sebelum deployment publik.

## Pengujian

```bash
php artisan test
```

Konfigurasi PHPUnit menggunakan SQLite in-memory. Pastikan ekstensi PDO SQLite tersedia di PHP yang dipakai untuk tes. MySQL tetap digunakan untuk menjalankan aplikasi lokal seperti di Laragon. Pemeriksaan sintaks PHP pada paket ini sudah dilakukan; suite Laravel belum dijalankan di lingkungan pembuat karena Composer dan driver PDO database tidak tersedia di sana. Jalankan `composer install` dan `php artisan test` pada Laragon sebelum asesmen.

## Struktur dokumen

- `docs/01-analisis-kebutuhan.md` – latar belakang, aktor, kebutuhan dan batasan.
- `docs/02-perancangan-sistem.md` – Use Case, sequence, state, komponen.
- `docs/03-desain-database.md` – ERD, relasi dan integritas.
- `database/sql/reporting_queries.sql` – contoh query JOIN, agregasi, dan laporan.
- `docs/04-pemetaan-kompetensi-bnsp.md` – pemetaan 10 unit kompetensi ke bukti proyek.
- `docs/05-rencana-pengujian.md` – kasus tes, debugging, profiling dan skalabilitas.
- `evidence/` – tempat menyimpan bukti asli setelah pengujian.

## Catatan asesmen

Dokumen ini merupakan rancangan pendukung proyek berdasarkan daftar kompetensi dan contoh dokumen yang dibagikan. Konfirmasi format akhir, tema, dan bukti yang diterima kepada asesor/LSP. Pemetaan kompetensi tidak menyatakan bahwa hasil asesmen sudah disetujui atau kompetensi telah dinyatakan lulus.

## Membuat repository GitHub baru

Buat repository kosong bernama `de-barba-bnsp` pada akun GitHub, lalu jalankan:

```bash
git init
git add .
git commit -m "Initial commit: De Barba BNSP project"
git branch -M main
git remote add origin https://github.com/Rulzz77/de-barba-bnsp.git
git push -u origin main
```

Jika nama repository yang dipilih berbeda, sesuaikan URL `origin`.
