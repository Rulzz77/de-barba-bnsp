# 4. Pemetaan 10 Unit Kompetensi

Pemetaan ini dibuat dari daftar 10 unit yang terlihat pada screenshot asesmen yang diberikan pengguna. Ini adalah rencana bukti proyek, bukan pernyataan bahwa asesor telah menyetujui pemetaan atau bahwa kompetensi sudah dinyatakan lulus.

| No. | Unit kompetensi pada lembar asesmen | Bagian proyek / bukti yang perlu disiapkan |
|---:|---|---|
| 1 | Menganalisis skalabilitas perangkat lunak | Catatan pagination, indeks database, query dashboard/laporan, skenario pertumbuhan data dan hasil uji beban. |
| 2 | Menggunakan SQL | Query agregasi pendapatan, filter status/tanggal, join relasi booking dan detail layanan. |
| 3 | Menerapkan akses basis data | Migration, Eloquent model, relasi, transaksi DB, dan foreign key. |
| 4 | Mengimplementasikan algoritma pemrograman | `ServiceCostCalculator` dan `BookingAvailabilityService`, termasuk kasus batas. |
| 5 | Membuat dokumentasi kode program | README, analisis kebutuhan, diagram UML, ERD, data dictionary, dan komentar kode penting. |
| 6 | Melakukan debugging | Lembar temuan bug, langkah reproduksi, penyebab, perubahan kode, dan hasil verifikasi. |
| 7 | Melakukan profiling program | Catat waktu endpoint/query sebelum dan sesudah optimasi; sertakan environment serta ukuran data. |
| 8 | Menerapkan code review | Checklist review, commit/PR, temuan, risiko, dan keputusan perbaikan. |
| 9 | Melaksanakan pengujian unit program | Tes calculator untuk total harga, durasi, input kosong, dan harga tidak valid. |
| 10 | Melaksanakan pengujian integrasi program | Tes alur booking, deteksi jadwal bentrok, pembatasan role, perubahan status, dan laporan. |

## Bukti tambahan yang disarankan

Buat folder `evidence/` untuk menyimpan screenshot aplikasi, output `php artisan test`, hasil query SQL, catatan profiling, debugging, dan review. Jangan mengisi hasil pengujian atau angka performa sebelum benar-benar dijalankan.
