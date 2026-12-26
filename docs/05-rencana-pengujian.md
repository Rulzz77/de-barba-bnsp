# 5. Rencana Pengujian

## Lingkup pengujian

| ID | Jenis | Skenario | Hasil yang diharapkan |
|---|---|---|---|
| UT-01 | Unit | Hitung total dua layanan | Total harga sesuai penjumlahan harga. |
| UT-02 | Unit | Hitung durasi dua layanan | Durasi sesuai penjumlahan menit. |
| UT-03 | Unit | Pilihan layanan kosong | Kalkulator menolak input kosong untuk harga dan durasi. |
| UT-04 | Unit | Harga negatif / durasi nol | Kalkulator menolak data tidak valid. |
| IT-01 | Integrasi | Pelanggan membuat booking valid | Booking dan detail tersimpan; harga/durasi dihitung server. |
| IT-02 | Integrasi | Jadwal tumpang tindih | Booking kedua ditolak. |
| IT-03 | Integrasi | Barber tidak aktif | Booking ditolak dan tidak ada transaksi tersimpan. |
| IT-04 | Integrasi | Durasi layanan melewati jam tutup | Booking ditolak. |
| IT-05 | Integrasi | Pelanggan membuka dashboard admin | Akses ditolak HTTP 403. |
| IT-06 | Integrasi | Riwayat booking pelanggan | Pelanggan hanya melihat booking miliknya sendiri. |
| IT-07 | Integrasi | Admin melompati status pending ke completed | Perubahan ditolak. |
| IT-08 | Integrasi | Admin mengubah status sesuai urutan | pending → confirmed → in_progress → completed berhasil. |
| IT-09 | Integrasi | Booking selesai masuk laporan | Transaksi selesai dan jumlah pendapatan ditampilkan; pending tidak dihitung. |

## Perintah menjalankan tes

~~~bash
php artisan test
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
~~~

## Perintah pemeriksaan kode

~~~bash
vendor/bin/pint --test
composer validate --no-check-publish
~~~

## Template catatan hasil

| Tanggal | ID tes | Environment | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|
| Isi setelah tes dijalankan | IT-01 | PHP / Laravel / MySQL | Isi hasil aktual | Lulus/Gagal | evidence/ |

## Checklist debugging

1. Catat gejala dan langkah reproduksi.
2. Catat pesan error, stack trace, atau query yang bermasalah.
3. Identifikasi penyebab yang dapat dibuktikan.
4. Catat file dan perubahan yang dilakukan.
5. Ulangi tes yang gagal dan tes regresi terkait.

## Checklist profiling dan skalabilitas

1. Catat versi PHP, Laravel, MySQL, spesifikasi mesin, dan konfigurasi debug.
2. Siapkan dataset dengan ukuran terukur (misalnya 100, 1.000, dan 10.000 booking) pada database uji.
3. Ukur endpoint dashboard, daftar booking, dan laporan dengan metode yang sama.
4. Periksa query berulang/N+1, gunakan eager loading dan pagination.
5. Catat waktu, jumlah query, dan penggunaan resource sebelum/sesudah perubahan.
6. Simpan hasil mentah dan screenshot di evidence/profiling/.

Jangan mengklaim hasil performa tanpa menjalankan pengukuran pada lingkungan yang dicatat.
