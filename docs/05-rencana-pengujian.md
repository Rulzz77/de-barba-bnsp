# 5. Rencana Pengujian

## 5.1 Lingkup dan matriks pengujian

| ID | Jenis | Skenario | Hasil yang diharapkan | Tes otomatis |
|---|---|---|---|---|
| UT-01 | Unit | Hitung total dua layanan | Total harga sesuai penjumlahan harga. | ServiceCostCalculatorTest |
| UT-02 | Unit | Hitung durasi dua layanan | Durasi sesuai penjumlahan menit. | ServiceCostCalculatorTest |
| UT-03 | Unit | Pilihan layanan kosong | Kalkulator menolak input kosong. | ServiceCostCalculatorTest |
| UT-04 | Unit | Harga negatif / durasi nol | Kalkulator menolak data tidak valid. | ServiceCostCalculatorTest |
| IT-01 | Integrasi | Registrasi pelanggan | Akun dibuat dengan role customer dan password hash. | AuthFlowTest |
| IT-02 | Integrasi | Login admin/pelanggan | Arah halaman sesuai role. | AuthFlowTest |
| IT-03 | Integrasi | Login salah | Login ditolak dengan pesan validasi. | AuthFlowTest |
| IT-04 | Integrasi | Admin menambah/mengubah layanan | Data tersimpan dan berubah sesuai input valid. | AdminCatalogTest |
| IT-05 | Integrasi | Admin mengelola barber | Data barber tersimpan dan status aktif dapat diubah. | AdminCatalogTest |
| IT-06 | Integrasi | Hapus layanan yang sudah punya transaksi | Penghapusan ditolak agar riwayat tetap utuh. | AdminCatalogTest |
| IT-07 | Integrasi | Pelanggan membuka halaman admin | Akses ditolak HTTP 403. | BookingFlowTest / AdminCatalogTest |
| IT-08 | Integrasi | Pelanggan membuat booking valid | Booking dan detail tersimpan; harga/durasi dihitung server. | BookingFlowTest |
| IT-09 | Integrasi | Jadwal tumpang tindih | Booking kedua ditolak. | BookingFlowTest |
| IT-10 | Integrasi | Booking dibatalkan | Slot booking yang dibatalkan dapat dipakai kembali. | BookingAvailabilityTest |
| IT-11 | Integrasi | Jarak antarbooking kurang dari buffer | Booking kedua ditolak. | BookingAvailabilityTest |
| IT-12 | Integrasi | Jarak sama dengan batas buffer | Booking kedua diterima. | BookingAvailabilityTest |
| IT-13 | Integrasi | Barber tidak aktif / layanan tidak aktif | Booking ditolak tanpa membuat transaksi. | BookingRulesTest |
| IT-14 | Integrasi | Durasi melewati jam tutup | Booking ditolak. | BookingRulesTest |
| IT-15 | Integrasi | Riwayat booking pelanggan | Pelanggan hanya melihat booking miliknya. | BookingRulesTest |
| IT-16 | Integrasi | Admin melompati urutan status | Perubahan status ditolak. | AdminReportTest |
| IT-17 | Integrasi | Booking cancelled dibuka kembali | Perubahan ditolak. | AdminReportTest |
| IT-18 | Integrasi | Laporan pendapatan | Hanya booking completed dihitung. | AdminReportTest |\n| IT-19 | Integrasi | Format tanggal booking tidak sesuai / melebihi 16 karakter | Input ditolak dan tidak ada booking dibuat. | BookingRulesTest |

| IT-20 | Integrasi | Booking saat istirahat barber | Booking ditolak. | BarberSchedulingTest |
| IT-21 | Integrasi | Barber libur mingguan | Booking ditolak. | BarberSchedulingTest |
| IT-22 | Integrasi | Barber memiliki cuti sehari penuh/sebagian hari | Booking pada rentang tersebut ditolak. | BarberSchedulingTest |
| IT-23 | Integrasi | Barbershop tutup mingguan/tanggal khusus | Booking ditolak. | BarberSchedulingTest |
| IT-24 | Integrasi | Perubahan shift bertabrakan dengan booking aktif | Perubahan shift ditolak. | BarberSchedulingTest |
| IT-25 | Integrasi | Perubahan jam usaha membatalkan validitas booking aktif | Perubahan ditolak. | BarbershopSettingsTest |
| IT-26 | Integrasi | Tanggal libur khusus memiliki booking aktif | Penambahan tanggal libur ditolak. | BarbershopSettingsTest |
| IT-27 | Integrasi | Pencarian booking berdasarkan pelanggan/kode/barber/status/tanggal | Hasil sesuai filter. | AdminBookingFilterTest |
| IT-28 | Integrasi | Pelanggan membatalkan booking sebelum batas waktu | Status menjadi cancelled. | BookingCancellationTest |
| IT-29 | Integrasi | Pelanggan membatalkan booking di dalam batas waktu | Pembatalan ditolak. | BookingCancellationTest |
| IT-30 | Integrasi | Pelanggan membatalkan booking milik orang lain/selesai | Permintaan ditolak. | BookingCancellationTest |

## 5.2 Menjalankan tes

~~~bash
# Semua tes
php artisan test

# Pisahkan unit dan feature
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Pemeriksaan format dan konfigurasi
vendor/bin/pint --test app/Services/BookingAvailabilityService.php tests/Feature/BarberSchedulingTest.php
composer validate --no-check-publish --no-check-lock
~~~

CI GitHub menggunakan PHP 8.3 dan SQLite in-memory untuk feedback cepat. Uji ulang di Laragon dengan MySQL lokal untuk memastikan migration, query, foreign key, dan perilaku transaksi sesuai database target.

## 5.3 Pengujian manual di Laragon

1. Pastikan MySQL berjalan dan `.env` menunjuk ke database uji `de_barba_bnsp`.
2. Jalankan `php artisan migrate:fresh --seed` hanya pada database uji yang boleh dikosongkan.
3. Login sebagai admin, uji layanan, barber, galeri, jam usaha, hari tutup, shift, istirahat, dan cuti.
4. Login sebagai pelanggan, buat booking dengan satu dan beberapa layanan.
5. Coba slot bentrok, slot dalam buffer, barber nonaktif, layanan nonaktif, waktu istirahat, cuti, hari tutup, dan waktu melewati jam tutup.
6. Uji pembatalan mandiri sebelum dan di dalam batas 60 menit.
7. Kembali ke admin, cari booking berdasarkan kode/nama/status/tanggal, lalu uji transisi status.
8. Pastikan laporan hanya menjumlahkan booking completed.
9. Catat hasil aktual, tanggal, environment, dan bukti screenshot/log.

## 5.4 Template catatan hasil

| Tanggal | ID tes | Environment | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|
| Isi setelah tes dilakukan | IT-08 | PHP / Laravel / MySQL | Isi hasil aktual | Lulus/Gagal | evidence/test-results/ |

## 5.5 Checklist debugging

1. Catat gejala, waktu, dan langkah reproduksi.
2. Simpan pesan error/stack trace dengan menyamarkan data pribadi dan secret.
3. Persempit penyebab melalui log, debugger, query, atau tes terfokus.
4. Catat file dan perubahan yang dilakukan serta alasan teknisnya.
5. Jalankan tes yang gagal dan tes regresi yang berkaitan.
6. Simpan before/after dan hasil tes ulang di `evidence/debugging/`.

## 5.6 Checklist profiling dan skalabilitas

1. Gunakan database uji, bukan data pelanggan produksi.
2. Catat versi PHP, Laravel, MySQL, spesifikasi perangkat, konfigurasi, dan jumlah record.
3. Jalankan baseline pada dashboard, daftar booking, dan laporan dengan dataset yang sama.
4. Catat waktu respons, jumlah query, query lambat, dan hasil `EXPLAIN`.
5. Terapkan satu optimasi pada satu waktu (misalnya indeks atau eager loading).
6. Ulangi pengukuran dengan metode dan dataset yang sama.
7. Simpan output mentah dan tabel perbandingan di `evidence/profiling/`.

Jangan mengarang angka performa atau menuliskan klaim "lebih cepat" tanpa pengukuran yang dapat diulang.
