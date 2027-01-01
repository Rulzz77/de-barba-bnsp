# Hasil GitHub Actions – Pengujian SQLite dan MySQL

- Tanggal: 26 Desember 2026
- Repository: Rulzz77/de-barba-bnsp
- Pull Request: [#1 – Harden booking flow and BNSP test coverage](https://github.com/Rulzz77/de-barba-bnsp/pull/1)
- Branch diuji: bnsp-assessment-hardening
- Commit branch pada saat run: 18b8588bd0e7f1d978265d7a8208eeaffa68a359
- Workflow run: [51944800859](https://github.com/Rulzz77/de-barba-bnsp/actions/runs/51944800859)
- Run number: 17
- Runner: Ubuntu GitHub-hosted
- PHP: 8.3
- Database: SQLite in-memory dan MySQL 8.4 service container

## Hasil SQLite
- Composer validation: berhasil.
- Composer install: berhasil.
- php artisan test: berhasil.
- Tes lulus: 27.
- Assertions: 86.
- Tes gagal: 0.
- Durasi suite: 0,70 detik.

## Hasil MySQL 8.4
- Composer validation: berhasil.
- Composer install: berhasil.
- php artisan test: berhasil.
- Tes lulus: 27.
- Assertions: 86.
- Tes gagal: 0.
- Durasi suite: 0,79 detik.

## Catatan temuan lintas database
Pengujian MySQL menemukan bahwa hasil agregasi SQL `SUM()` dapat diterima sebagai string dari PDO, sedangkan SQLite menghasilkan integer. Assertion pada tes laporan dinormalisasi ke integer agar memeriksa nilai numerik, bukan bergantung pada tipe hasil driver.

## Batas bukti
Ini adalah hasil CI otomatis pada SQLite in-memory dan MySQL 8.4 service container. Ini belum menjadi bukti aplikasi telah diuji secara manual di Laragon, belum mencakup screenshot UI, dan tidak menggantikan demonstrasi langsung saat asesmen.
