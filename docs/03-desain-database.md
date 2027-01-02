# 3. Desain Basis Data

## 3.1 Entity Relationship Diagram (ERD)

~~~mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    BARBERS ||--o{ BOOKINGS : melayani
    BOOKINGS ||--|{ BOOKING_DETAILS : memiliki
    SERVICES ||--o{ BOOKING_DETAILS : dipilih

    USERS {
      bigint id PK
      varchar name
      varchar email UK
      varchar phone
      varchar password
      enum role
    }
    BARBERS {
      bigint id PK
      varchar name
      varchar phone
      boolean is_active
    }
    SERVICES {
      bigint id PK
      varchar name UK
      varchar description
      int price
      int duration_minutes
      boolean is_active
    }
    BOOKINGS {
      bigint id PK
      bigint user_id FK
      bigint barber_id FK
      varchar booking_code UK
      datetime schedule_at
      int total_price
      int duration_minutes
      enum status
      varchar notes
    }
    BOOKING_DETAILS {
      bigint id PK
      bigint booking_id FK
      bigint service_id FK
      int price
      int duration_minutes
    }
~~~

## 3.2 Relasi

| Relasi | Kardinalitas | Penjelasan |
|---|---|---|
| Users – Bookings | 1 : N | Satu pelanggan dapat membuat banyak booking. |
| Barbers – Bookings | 1 : N | Satu barber dapat melayani banyak booking pada waktu berbeda. |
| Bookings – Booking Details | 1 : N | Satu booking memiliki satu atau lebih rincian layanan. |
| Services – Booking Details | 1 : N | Satu layanan dapat dipilih pada banyak rincian booking. |
| Bookings – Services | N : M | Dihubungkan oleh tabel pivot `booking_details`. |

## 3.3 Data dictionary

### Tabel `users`

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas pengguna. |
| name | VARCHAR(100) | Nama pengguna. |
| email | VARCHAR(150), UNIQUE | Email login. |
| phone | VARCHAR(25), NULL | Nomor telepon. |
| password | VARCHAR | Password yang disimpan dalam bentuk hash. |
| role | ENUM(admin, customer) | Hak akses pengguna. |
| email_verified_at | TIMESTAMP, NULL | Waktu verifikasi email (opsional). |
| remember_token | VARCHAR, NULL | Token remember-me Laravel. |

### Tabel `barbers`

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas barber. |
| name | VARCHAR(100) | Nama barber. |
| phone | VARCHAR(25), NULL | Nomor telepon barber. |
| is_active | BOOLEAN, INDEX | Status barber tersedia atau tidak. |

### Tabel `services`

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas layanan. |
| name | VARCHAR(100), UNIQUE | Nama layanan. |
| description | VARCHAR(500), NULL | Deskripsi layanan. |
| price | UNSIGNED INT | Harga layanan dalam rupiah. |
| duration_minutes | UNSIGNED SMALLINT | Durasi layanan dalam menit. |
| is_active | BOOLEAN, INDEX | Status layanan aktif. |

### Tabel `bookings`

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas booking. |
| user_id | BIGINT, FK → users.id | Pelanggan pemilik booking. |
| barber_id | BIGINT, FK → barbers.id | Barber yang dipilih. |
| booking_code | VARCHAR(20), UNIQUE | Kode transaksi. |
| schedule_at | DATETIME | Tanggal dan waktu mulai booking. |
| total_price | UNSIGNED INT | Total harga saat booking dibuat. |
| duration_minutes | UNSIGNED SMALLINT | Total durasi layanan saat booking dibuat. |
| status | ENUM | pending, confirmed, in_progress, completed, cancelled. |
| notes | VARCHAR(500), NULL | Catatan pelanggan. |

### Tabel `booking_details`

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas detail. |
| booking_id | BIGINT, FK → bookings.id | Booking induk; cascade saat booking dihapus. |
| service_id | BIGINT, FK → services.id | Layanan yang dipilih; restrict saat layanan masih direferensikan. |
| price | UNSIGNED INT | Snapshot harga layanan saat transaksi dibuat. |
| duration_minutes | UNSIGNED SMALLINT | Snapshot durasi layanan saat transaksi dibuat. |
| booking_id + service_id | UNIQUE | Layanan yang sama tidak boleh tercatat dua kali dalam satu booking. |

## 3.4 Normalisasi dan integritas

- Tabel `booking_details` memecah relasi many-to-many booking dan layanan.
- Harga dan durasi disimpan sebagai snapshot sehingga perubahan master layanan tidak mengubah transaksi historis.
- Foreign key mencegah booking menunjuk ke pengguna atau barber yang tidak ada.
- Penghapusan layanan/barber yang sudah memiliki riwayat booking ditolak pada level aplikasi; data historis tetap aman.
- Password disimpan melalui hashing Laravel, bukan teks biasa.
- Role membatasi route admin melalui middleware.

## 3.5 Indeks

| Tabel | Indeks | Tujuan |
|---|---|---|
| users | UNIQUE(email), INDEX(role) | Login dan filter role. |
| services | UNIQUE(name), INDEX(is_active) | Mencari layanan dan menyaring layanan aktif. |
| barbers | INDEX(is_active) | Menyaring barber aktif. |
| bookings | INDEX(barber_id, schedule_at, status) | Membatasi kandidat booking saat memeriksa bentrokan jadwal. |
| bookings | INDEX(status, schedule_at) | Membantu daftar dan laporan berdasarkan status/tanggal. |
| booking_details | UNIQUE(booking_id, service_id) | Menjaga keunikan layanan per booking. |

## 3.6 Contoh SQL

Query laporan yang dapat diuji pada MySQL tersedia di `database/sql/reporting_queries.sql`. Jalankan menggunakan database uji, simpan query dan hasilnya di `evidence/test-results/`. Jangan masukkan data pribadi pelanggan nyata ke bukti asesmen.

## 3.7 Logical Record Structure (LRS)

Representasi record logis dan foreign key:

~~~text
USERS
  PK id
  UK email
      |
      | 1 : N (user_id)
      v
BOOKINGS
  PK id
  FK user_id      -> USERS.id
  FK barber_id    -> BARBERS.id
  UK booking_code
      |
      | 1 : N (booking_id)
      v
BOOKING_DETAILS
  PK id
  FK booking_id   -> BOOKINGS.id
  FK service_id   -> SERVICES.id
  UK (booking_id, service_id)

BARBERS
  PK id
      |
      | 1 : N (barber_id)
      +--------------------> BOOKINGS

SERVICES
  PK id
      |
      | 1 : N (service_id)
      +--------------------> BOOKING_DETAILS
~~~

Satu pengguna dan satu barber dapat berelasi dengan banyak booking. Setiap booking memiliki satu atau lebih baris detail layanan, sedangkan satu layanan dapat muncul pada banyak detail booking. Tabel `booking_details` menjadi penghubung relasi many-to-many antara `bookings` dan `services`. Kolom harga dan durasi di tabel detail merupakan snapshot transaksi.

## 3.8 Struktur data operasional

### Tabel barber_schedules

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas jadwal. |
| barber_id | BIGINT, FK → barbers.id, CASCADE | Barber pemilik jadwal. |
| day_of_week | TINYINT, 0–6 | Hari mingguan, Minggu = 0. |
| start_time / end_time | TIME, NULL | Jam kerja. |
| break_start / break_end | TIME, NULL | Rentang istirahat; keduanya kosong atau diisi. |
| is_day_off | BOOLEAN | Menandai hari libur barber. |
| barber_id + day_of_week | UNIQUE | Satu konfigurasi jadwal per barber per hari. |

### Tabel barber_time_offs

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas cuti/izin. |
| barber_id | BIGINT, FK → barbers.id, CASCADE | Barber terkait. |
| off_date | DATE | Tanggal ketidakhadiran. |
| start_time / end_time | TIME, NULL | Rentang waktu; kosong keduanya berarti sehari penuh. |
| reason | VARCHAR(160), NULL | Keterangan. |

### Tabel barbershop_settings dan shop_closures

| Tabel / kolom | Tipe / batasan | Keterangan |
|---|---|---|
| barbershop_settings.id | BIGINT, PK | Identitas record pengaturan. |
| barbershop_settings.setting_key | VARCHAR(40), UNIQUE | Kunci tunggal bernilai `main`; tidak bergantung pada urutan auto-increment. |
| barbershop_settings.open_time | TIME | Jam buka. |
| barbershop_settings.close_time | TIME | Jam tutup. |
| barbershop_settings.closed_days | JSON, NULL | Array hari tutup mingguan, Minggu = 0. |
| shop_closures.id | BIGINT, PK | Identitas tanggal libur. |
| shop_closures.closed_date | DATE, UNIQUE | Tanggal libur khusus. |
| shop_closures.reason | VARCHAR(160), NULL | Keterangan libur. |

### Tabel galleries

| Kolom | Tipe / batasan | Keterangan |
|---|---|---|
| id | BIGINT, PK | Identitas foto. |
| title | VARCHAR | Judul galeri. |
| image_path | VARCHAR | Path foto pada public storage. |

### Relasi operasional

- Satu barber memiliki banyak jadwal mingguan dan banyak catatan ketidakhadiran.
- Pengaturan usaha disimpan pada satu record; tanggal libur khusus disimpan terpisah.
- Galeri berdiri sendiri dan tidak berelasi dengan data booking.
- Perubahan jadwal yang bertabrakan dengan booking aktif ditolak oleh aplikasi.
