# 1. Analisis Kebutuhan Sistem

## Identitas proyek

- **Nama:** De Barba – Sistem Informasi Booking Barbershop Berbasis Web
- **Skema:** Analisis Program (mengikuti istilah pada berkas contoh peserta yang diberikan)
- **Tujuan:** membantu pengelolaan layanan, barber, reservasi pelanggan, status pengerjaan, dan laporan pendapatan.
- **Teknologi:** Laravel 13, PHP 8.3+, MySQL, Blade, Bootstrap 5.

## Latar belakang

Pencatatan reservasi secara manual berisiko menyebabkan data pelanggan tercecer, jadwal barber bertabrakan, dan rekap pendapatan terlambat. Sistem ini memusatkan data layanan, barber, dan booking pada satu basis data. Pelanggan membuat reservasi, sementara admin mengelola data serta memproses status booking.

## Tujuan sistem

1. Menyediakan pencatatan reservasi barbershop berbasis web.
2. Mengurangi bentrokan jadwal dengan validasi ketersediaan barber.
3. Menghitung biaya dan durasi berdasarkan layanan yang dipilih.
4. Menyediakan pengelolaan data master oleh admin.
5. Menampilkan rekap transaksi selesai dan pendapatan.

## Aktor dan hak akses

| Aktor | Hak akses |
|---|---|
| Pelanggan | Registrasi, login, melihat layanan/barber, membuat booking, melihat riwayat booking sendiri. |
| Admin | Login, melihat dashboard, mengelola layanan dan barber, mengubah status booking, melihat laporan. |

## Kebutuhan fungsional

| ID | Kebutuhan |
|---|---|
| F-01 | Sistem menyediakan registrasi pelanggan dan login pengguna. |
| F-02 | Sistem membedakan akses admin dan pelanggan. |
| F-03 | Admin dapat menambah, melihat, mengubah, dan menghapus layanan. |
| F-04 | Admin dapat menambah, melihat, mengubah, dan menghapus data barber. |
| F-05 | Pelanggan dapat memilih satu atau lebih layanan dan barber. |
| F-06 | Sistem menghitung total harga dan durasi dari data layanan di server. |
| F-07 | Sistem memeriksa jam operasional dan bentrokan jadwal barber. |
| F-08 | Pelanggan hanya dapat melihat riwayat booking miliknya sendiri. |
| F-09 | Admin dapat memproses status pending → confirmed → in progress → completed atau cancelled sesuai alur. |
| F-10 | Admin dapat melihat jumlah transaksi dan total pendapatan transaksi selesai. |

## Kebutuhan nonfungsional

- Aplikasi berbasis web dan berjalan di lingkungan lokal Laragon.
- Data disimpan dalam MySQL dengan foreign key, indeks, dan validasi server-side.
- Kata sandi disimpan menggunakan hashing bawaan Laravel.
- Halaman admin hanya dapat diakses akun ber-role admin.
- Daftar booking, layanan, barber, dan laporan menggunakan pagination.
- Tampilan responsif dengan bahasa Indonesia.

## Batasan ruang lingkup

Proyek asesmen ini sengaja memusatkan alur pada data master, booking, pengelolaan status, dan laporan. Integrasi AI, pembayaran Midtrans, OTP, login Google, QR check-in, loyalty, notifikasi, dan pengelolaan keluhan bukan bagian dari versi asesmen ini. Batasan tersebut tidak mengubah atau menghapus fitur pada repository De Barba utama.
