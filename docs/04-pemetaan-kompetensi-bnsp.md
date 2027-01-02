# 4. Pemetaan 10 Unit Kompetensi

Pemetaan berikut mengikuti daftar 10 unit yang dicatat dari lembar asesmen yang dibagikan. Nama unit tetap perlu dicocokkan sekali lagi dengan lembar resmi asesor/LSP. Pemetaan ini adalah rencana bukti proyek, bukan pernyataan bahwa asesor telah menyetujui atau kompetensi sudah dinyatakan lulus.

| No. | Unit kompetensi | Implementasi / artefak di proyek | Bukti yang perlu diserahkan | Status bukti |
|---:|---|---|---|---|
| 1 | Menganalisis skalabilitas perangkat lunak | Pagination daftar booking/master, eager loading, indeks pencarian jadwal dan laporan. | Catatan dataset, konfigurasi mesin, waktu respons/query, EXPLAIN, dan perbandingan terukur. | Belum diukur di Laragon. |
| 2 | Menggunakan SQL | Query agregasi pendapatan, JOIN booking-pelanggan-barber-layanan, filter status. | File SQL, screenshot query dan hasil MySQL dengan data uji. | Query ada; hasil eksekusi MySQL perlu dilampirkan. |
| 3 | Menerapkan akses basis data | Migration, Eloquent model/relasi, foreign key, transaksi dan lockForUpdate. | Struktur migration, ERD, hasil migrate, dan bukti data tersimpan/terbaca. | Implementasi tersedia; bukti MySQL lokal diperlukan. |
| 4 | Mengimplementasikan algoritma pemrograman | ServiceCostCalculator dan BookingAvailabilityService. | Penjelasan input-output, pseudocode/flowchart, kasus normal dan kasus batas. | Implementasi dan tes otomatis tersedia. |
| 5 | Membuat dokumentasi kode program | README, analisis kebutuhan, use case, class/activity/sequence/state diagram, ERD, data dictionary. | Dokumen proyek yang telah diperiksa kesesuaiannya dengan aplikasi. | Dokumentasi disiapkan; cek hasil render diagram sebelum final. |
| 6 | Melakukan debugging | Validasi input, logika bentrokan jadwal, transaksi booking, dan alur status. | Satu atau lebih catatan bug nyata: gejala, reproduksi, penyebab, perubahan, tes regresi. | Template tersedia; isi dari temuan nyata saat praktik. |
| 7 | Melakukan profiling program | Indeks, pagination, eager loading, query jadwal/laporan. | Data uji terukur, metode, waktu, jumlah query, EXPLAIN dan hasil sebelum/sesudah. | Belum ada hasil pengukuran nyata. |
| 8 | Menerapkan code review | Pull request perubahan, checklist keamanan/validasi/query/tes, tindak lanjut temuan. | PR/commit, review checklist bertanggal, identitas reviewer, dan bukti perbaikan. | PR tersedia; review independen perlu dilakukan bila diminta asesor. |
| 9 | Melaksanakan pengujian unit program | Tes kalkulator harga dan durasi, termasuk input kosong/tidak valid. | Output `php artisan test --testsuite=Unit` dan penjelasan kasus uji. | Gunakan jumlah tes dan assertions aktual dari hasil CI terbaru; simpan output Laragon bila diminta. |
| 10 | Melaksanakan pengujian integrasi program | Tes registrasi/login, role, CRUD admin, booking, jadwal, status, dan laporan. | Matriks tes, hasil aktual MySQL/Laragon, screenshot dan log. | Gunakan jumlah tes dan assertions aktual dari hasil CI terbaru; demonstrasi manual Laragon dan screenshot masih diperlukan. |

## Peta lokasi bukti

- Rencana kebutuhan dan desain: `docs/01` sampai `docs/03`.
- SQL: `database/sql/reporting_queries.sql`.
- Hasil baseline CI awal: `evidence/test-results/github-actions-baseline-2026-12-26.md`.\n- Hasil CI SQLite + MySQL 8.4: `evidence/test-results/`.
- Jadwal barber, waktu istirahat, cuti, jam usaha, hari libur, filter booking, dan pembatalan mandiri memiliki skenario integrasi pada `tests/Feature/`.
- Catatan debugging: `evidence/debugging/`.
- Hasil profiling: `evidence/profiling/`.
- Code review: `evidence/code-review/`.
- Screenshot fitur: `evidence/screenshots/`.

## Batas klaim

Bukti otomatis GitHub Actions menggunakan SQLite in-memory dan MySQL 8.4 service container; ini belum membuktikan bahwa aplikasi sudah diuji secara manual di MySQL Laragon. Template debugging/profiling tidak dihitung sebagai hasil praktik sampai diisi dengan pengamatan dan output asli. Jangan mengganti status "belum diuji" menjadi "lulus" tanpa bukti.
