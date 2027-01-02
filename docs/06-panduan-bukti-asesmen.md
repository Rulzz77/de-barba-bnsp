# 6. Panduan Pengumpulan Bukti Asesmen

## Tujuan
Dokumen ini membantu menyiapkan bukti untuk demonstrasi proyek De Barba pada skema Analisis Program. Bukti harus berasal dari kegiatan yang benar-benar dilakukan pada aplikasi dan lingkungan yang dicatat. Template kosong bukan bukti hasil.

## Urutan demonstrasi aplikasi
1. Jalankan MySQL dan aplikasi melalui Laragon.
2. Login sebagai pelanggan demo, tampilkan daftar layanan/barber, buat booking, lalu buka riwayat booking.
3. Coba membuat booking pada slot yang bentrok dan slot yang masih berada dalam buffer.
4. Tampilkan jam buka, hari tutup, tanggal libur khusus, shift barber, jam istirahat, serta pengaturan cuti.
5. Login sebagai pelanggan, buat booking, tampilkan riwayat, dan uji pembatalan sebelum serta di dalam batas 60 menit.
6. Tunjukkan pencarian/filter booking berdasarkan kode, pelanggan, barber, status, dan rentang tanggal.
7. Login kembali sebagai admin, tampilkan perubahan status, galeri, dashboard, dan laporan.
8. Tunjukkan pembatasan akses ketika pelanggan membuka URL admin.
9. Tunjukkan migration, model Eloquent, query SQL, kalkulator harga/durasi, dan service ketersediaan jadwal.
10. Jalankan seluruh tes dan tampilkan hasilnya.

Gunakan akun demo lokal saja. Jangan mengambil screenshot yang menampilkan password, file .env, token, atau identitas pelanggan nyata.

## Bukti per kompetensi
| Kompetensi | Bukti minimum yang sebaiknya disiapkan |
|---|---|
| Skalabilitas | Dataset uji, spesifikasi perangkat, jumlah record, metode uji, EXPLAIN, waktu respons/query sebelum-sesudah. |
| SQL | File query, screenshot query MySQL, hasil tabel, dan penjelasan JOIN/agregasi/filter. |
| Akses basis data | Migration, model/relasi, hasil migrate, foreign key, serta bukti transaksi tersimpan. |
| Algoritma | Diagram alir, penjelasan input-output kalkulator dan availability, contoh perhitungan, kasus batas. |
| Dokumentasi | README, analisis kebutuhan, use case, class/activity/sequence/state diagram, ERD, LRS/data dictionary. |
| Debugging | Catatan bug riil dengan reproduksi, error, akar masalah, perubahan, tes ulang, dan bukti. |
| Profiling | Catatan environment, dataset, baseline, optimasi, pengukuran ulang, dan kesimpulan berbasis angka. |
| Code review | Pull request, checklist, temuan aktual, keputusan, commit perbaikan, reviewer dan tanggal. |
| Unit test | Daftar unit test, output perintah, assertions, dan penjelasan hasil. |
| Integration test | Skenario end-to-end, environment database, hasil aktual, screenshot/log, dan status. |

## Prosedur SQL di MySQL
1. Pastikan koneksi .env mengarah ke database uji.
2. Buka database/sql/reporting_queries.sql di editor database.
3. Jalankan satu query per satu.
4. Simpan screenshot query dan hasilnya, sertakan nama database uji serta tanggal.
5. Cocokkan jumlah dan total dengan data booking uji yang diketahui.

Jangan menjalankan query asesmen terhadap database pelanggan nyata.

## Prosedur profiling
1. Buat salinan database uji dengan data sintetis.
2. Tentukan ukuran dataset (misalnya 100, 1.000, dan 10.000 booking).
3. Jalankan endpoint dashboard, daftar booking, dan laporan pada kondisi yang sama.
4. Catat median waktu dari beberapa pengulangan, jumlah query, dan hasil EXPLAIN.
5. Lakukan satu perubahan optimasi, ulangi pengukuran dengan dataset dan metode yang sama.
6. Simpan output mentah dan tabel perbandingan di evidence/profiling/.

Jangan mengisi angka perkiraan sebagai hasil. Bila pengujian belum dilakukan, tulis "belum diukur".

## Prosedur debugging
1. Pilih bug yang benar-benar ditemukan ketika menjalankan aplikasi.
2. Catat kondisi awal dan langkah reproduksi secara berurutan.
3. Simpan pesan error/stack trace yang sudah disamarkan.
4. Jelaskan penyebab berdasarkan bukti (baris kode, query, atau hasil eksperimen).
5. Tautkan commit yang memperbaiki dan tes regresinya.
6. Isi evidence/debugging/template.md dan lampirkan screenshot/log yang aman.

## Prosedur code review
1. Buka Pull Request yang berisi perubahan.
2. Periksa validasi, hak akses, query/database, transaksi, penanganan error, dan tes.
3. Catat temuan nyata, tingkat risiko, rekomendasi, dan tindak lanjut.
4. Minta reviewer melakukan review jika asesmen mensyaratkan pemeriksaan oleh orang lain.
5. Simpan identitas reviewer dan tanggal sesuai kenyataan; jangan mengisi review fiktif.

## Penamaan file
Gunakan format YYYY-MM-DD-topik-jenis-bukti.ext, contohnya 2026-12-26-booking-pelanggan.png. Gunakan data uji dan samarkan informasi pribadi.
