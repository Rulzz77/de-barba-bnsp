# De Barba – BNSP Analisis Program

Versi proyek De Barba yang berdiri sendiri untuk latihan dan persiapan asesmen skema Analisis Program. Repository ini terpisah dari `Rulzz77/barbershop-web`; perubahan di sini tidak mengubah proyek utama.

## Ruang lingkup aplikasi

- Registrasi dan login dengan pembagian peran admin dan pelanggan.
- CRUD layanan dan barber oleh admin.
- Booking pelanggan dengan kalkulasi harga/durasi dari database.
- Pengaturan jam buka, hari tutup mingguan, dan tanggal libur khusus.
- Jadwal kerja mingguan barber, istirahat, serta cuti atau ketidakhadiran.
- Validasi shift, jam usaha, bentrokan booking, buffer persiapan, dan batas minimal waktu pemesanan.
- Riwayat booking pribadi, pembatalan mandiri sebelum batas waktu, serta pencarian/filter booking admin.
- Dashboard dan laporan pendapatan dari booking berstatus selesai.
- Galeri foto yang dapat diisi dan dikelola admin.

Data layanan, barber, dan foto galeri sengaja tidak diisi otomatis. Admin memasukkan data milik De Barba sendiri melalui panel admin.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL 8+
- Blade + Bootstrap 5
- PHPUnit 12

## Menjalankan di Laragon

1. Buat database MySQL bernama `de_barba_bnsp`.
2. Salin `.env.example` menjadi `.env`.
3. Atur koneksi MySQL pada `.env` (DB_DATABASE, DB_USERNAME, DB_PASSWORD).
4. Jalankan:

~~~bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
~~~

5. Buka http://127.0.0.1:8000.

## Akun demo lokal

| Role | Email | Password |
|---|---|---|
| Admin | admin@debarba.test | password123 |

Akun admin demo hanya dibuat pada environment `local` dan `testing`. Seeder tidak membuat pelanggan, layanan, barber, atau foto contoh. Di environment production, buat akun admin sendiri melalui Tinker.

~~~bash
php artisan tinker
~~~

~~~php
\App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@domain-anda.com',
    'phone' => '08xxxxxxxxxx',
    'password' => \Illuminate\Support\Facades\Hash::make('GANTI-DENGAN-KATA-SANDI-KUAT'),
    'role' => 'admin',
]);
~~~

Setelah itu, masuk ke panel admin untuk memasukkan data barber, layanan, dan foto galeri. Jadwal barber dan jam usaha bisa diatur pada menu Operasional. Perintah `php artisan storage:link` diperlukan agar foto galeri dari storage dapat ditampilkan di situs.

## Pengujian

Tes otomatis menggunakan konfigurasi PHPUnit SQLite in-memory agar dapat dijalankan konsisten pada CI:

~~~bash
php artisan test
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
composer validate --no-check-publish --no-check-lock
vendor/bin/pint --test app/Services/BookingAvailabilityService.php tests/Feature/BarberSchedulingTest.php
~~~

Workflow GitHub Actions memasang PHP 8.3, memvalidasi Composer, lalu menjalankan seluruh tes pada SQLite in-memory dan MySQL 8.4. Kedua job CI tetap tidak menggantikan uji manual di Laragon untuk memeriksa konfigurasi lokal, tampilan, dan bukti demonstrasi.

## Peta dokumen

- `docs/01-analisis-kebutuhan.md` – latar belakang, aktor, kebutuhan, dan batasan.
- `docs/02-perancangan-sistem.md` – use case, class, activity, sequence, dan state diagram.
- `docs/03-desain-database.md` – ERD, relasi, data dictionary, indeks, dan integritas.
- `database/sql/reporting_queries.sql` – contoh JOIN, agregasi, dan laporan SQL.
- `docs/04-pemetaan-kompetensi-bnsp.md` – pemetaan 10 unit kompetensi dan bukti.
- `docs/05-rencana-pengujian.md` – matriks tes, debugging, profiling, dan skalabilitas.
- `docs/06-panduan-bukti-asesmen.md` – cara mengumpulkan bukti nyata tanpa mengarang hasil.
- `evidence/` – tempat screenshot dan catatan hasil pelaksanaan.

## Catatan asesmen

Dokumen ini adalah rancangan pendukung proyek berdasarkan materi dan contoh yang dibagikan. Konfirmasi format akhir dan bukti yang diterima kepada asesor/LSP. Pemetaan kompetensi bukan pernyataan bahwa asesor telah menyetujui atau kompetensi telah dinyatakan lulus.
