# 2. Perancangan Sistem

## 2.1 Use Case Diagram

~~~mermaid
flowchart LR
    Customer([Pelanggan])
    Admin([Admin])
    subgraph Sistem De Barba
      UC1((Registrasi / Login))
      UC2((Lihat layanan, barber, dan galeri))
      UC3((Buat booking))
      UC4((Lihat riwayat booking))
      UC5((Kelola layanan))
      UC6((Kelola barber))
      UC7((Kelola status booking))
      UC8((Lihat laporan))
      UC9((Lihat dashboard))
      UC10((Kelola galeri))
      UC11((Atur shift dan cuti barber))
      UC12((Atur jam usaha dan hari libur))
      UC13((Cari booking))
      UC14((Batalkan booking sendiri))
    end
    Customer --> UC1
    Customer --> UC2
    Customer --> UC3
    Customer --> UC4
    Customer --> UC14
    Admin --> UC1
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
~~~

## 2.2 Class Diagram

Diagram berikut merangkum model operasional, controller, dan service yang digunakan pada kode.

~~~mermaid
classDiagram
    class User {
      +id
      +name
      +email
      +phone
      +role
      +isAdmin()
      +bookings()
    }
    class Barber {
      +id
      +name
      +phone
      +is_active
      +bookings()
      +schedules()
      +timeOffs()
    }
    class BarberSchedule {
      +barber_id
      +day_of_week
      +start_time
      +end_time
      +break_start
      +break_end
      +is_day_off
    }
    class BarberTimeOff {
      +barber_id
      +off_date
      +start_time
      +end_time
      +reason
    }
    class BarbershopSetting {
      +setting_key
      +open_time
      +close_time
      +closed_days
      +current()
      +lockCurrent()
    }
    class ShopClosure {
      +closed_date
      +reason
    }
    class Service {
      +id
      +name
      +price
      +duration_minutes
      +is_active
      +bookings()
    }
    class Booking {
      +id
      +user_id
      +barber_id
      +booking_code
      +schedule_at
      +total_price
      +duration_minutes
      +status
      +customer()
      +barber()
      +services()
    }
    class BookingDetail {
      +booking_id
      +service_id
      +price
      +duration_minutes
    }
    class ServiceCostCalculator {
      +total(services) int
      +duration(services) int
    }
    class BookingAvailabilityService {
      +scheduleIssue(barber, start, duration) string|null
      +isAvailable(barberId, start, duration) bool
    }
    class BookingController {
      +index()
      +create()
      +store()
      +cancel()
    }
    class BookingManagementController {
      +index()
      +updateStatus()
    }
    class ShiftController {
      +index()
      +updateSchedule()
      +storeTimeOff()
      +destroyTimeOff()
    }
    class SettingsController {
      +index()
      +update()
      +storeClosure()
      +destroyClosure()
    }
    User "1" --> "0..*" Booking : membuat
    Barber "1" --> "0..*" Booking : melayani
    Barber "1" --> "0..7" BarberSchedule : jadwal mingguan
    Barber "1" --> "0..*" BarberTimeOff : ketidakhadiran
    Booking "1" *-- "1..*" BookingDetail : memiliki
    Service "1" --> "0..*" BookingDetail : dipilih
    BookingController ..> ServiceCostCalculator : menghitung
    BookingController ..> BookingAvailabilityService : memeriksa
    BookingController ..> BarbershopSetting : mengunci pengaturan
    ShiftController ..> BarberSchedule : mengelola
    ShiftController ..> BarberTimeOff : mengelola
    SettingsController ..> BarbershopSetting : mengelola
    SettingsController ..> ShopClosure : mengelola
~~~

Catatan: `BookingDetail` adalah tabel pivot `booking_details` pada relasi many-to-many Eloquent, bukan model Eloquent terpisah. `BarbershopSetting` menggunakan satu baris dengan `setting_key = main`; kunci unik ini tidak bergantung pada nilai auto-increment.

## 2.3 Activity Diagram

### Login pengguna

~~~mermaid
flowchart TD
    A([Mulai]) --> B[Pengguna membuka halaman login]
    B --> C[Masukkan email dan kata sandi]
    C --> D{Validasi input}
    D -- Tidak valid --> E[Tampilkan pesan validasi]
    E --> C
    D -- Valid --> F{Kredensial cocok?}
    F -- Tidak --> G[Tampilkan email atau kata sandi tidak sesuai]
    G --> C
    F -- Ya --> H{Peran pengguna}
    H -- Admin --> I[Dashboard admin]
    H -- Pelanggan --> J[Halaman booking pelanggan]
    I --> K([Selesai])
    J --> K
~~~

### Pelanggan membuat booking

~~~mermaid
flowchart TD
    A([Mulai]) --> B[Login sebagai pelanggan]
    B --> C[Pilih layanan, barber, tanggal, dan waktu]
    C --> D{Input lolos validasi?}
    D -- Tidak --> E[Tampilkan kesalahan input]
    E --> C
    D -- Ya --> F[Buka transaksi database]
    F --> G[Kunci dan periksa barber]
    G --> H[Kunci dan periksa layanan]
    H --> I[Hitung total harga dan durasi dari database]
    I --> J{Jam operasional terpenuhi?}
    J -- Tidak --> R[Rollback transaksi]
    J -- Ya --> L{Jadwal dan jeda tersedia?}
    L -- Tidak --> R
    L -- Ya --> M[Simpan booking]
    M --> N[Simpan snapshot detail layanan]
    N --> O[Commit transaksi]
    O --> P[Tampilkan kode booking]
    P --> Q([Selesai])
    R --> S[Tampilkan pesan penolakan]
    S --> Q
~~~

### Admin mengubah status booking

~~~mermaid
flowchart TD
    A([Mulai]) --> B[Admin membuka daftar booking]
    B --> C[Pilih status tujuan]
    C --> D[Validasi input status]
    D --> E[Buka transaksi dan kunci record booking]
    E --> F[Baca status terkini dari database]
    F --> G{Transisi diperbolehkan?}
    G -- Tidak --> H[Batalkan perubahan dan tampilkan pesan]
    G -- Ya --> I[Simpan status baru]
    I --> J[Commit transaksi]
    H --> K([Selesai])
    J --> K
~~~

## 2.4 Sequence Diagram Booking

~~~mermaid
sequenceDiagram
    actor P as Pelanggan
    participant W as Web De Barba
    participant V as Validasi Booking
    participant DB as MySQL
    P->>W: Pilih layanan, barber, tanggal, waktu
    W->>DB: Baca data awal
    W->>V: Validasi input
    V->>DB: Mulai transaksi dan kunci barber
    V->>DB: Kunci layanan terpilih
    V->>V: Hitung harga dan durasi dari data database
    V->>DB: Periksa jam operasional dan jadwal bentrok
    alt Data tidak aktif / jam tidak sesuai / jadwal bentrok
      V->>DB: Rollback
      W-->>P: Tampilkan pesan kesalahan
    else Jadwal tersedia
      V->>DB: Simpan booking dan snapshot detail
      V->>DB: Commit
      W-->>P: Tampilkan kode booking
    end
~~~

## 2.5 State Diagram Booking

~~~mermaid
stateDiagram-v2
    [*] --> Pending
    Pending --> Confirmed: Admin konfirmasi
    Pending --> Cancelled: Admin atau pelanggan sesuai aturan
    Confirmed --> InProgress: Admin mulai layanan
    Confirmed --> Cancelled: Admin atau pelanggan sesuai aturan
    InProgress --> Completed: Admin selesaikan
    Completed --> [*]
    Cancelled --> [*]
~~~

Transisi bersifat satu arah. Status `completed` dan `cancelled` merupakan status akhir dan tidak dapat dibuka kembali. Perubahan status membaca ulang record dengan `lockForUpdate()` dalam transaksi.

## 2.6 Komponen dan tanggung jawab

| Komponen | Tanggung jawab |
|---|---|
| `AuthController` | Registrasi, login, logout, dan pengalihan berdasarkan role. |
| `EnsureUserIsAdmin` | Membatasi route admin untuk role admin. |
| `BookingController` | Riwayat milik pelanggan, formulir, penyimpanan booking, dan pembatalan mandiri sebelum batas waktu. |
| `BookingManagementController` | Pencarian/filter booking admin dan transisi status. |
| `ShiftController` | Mengatur jam kerja, istirahat, hari libur, dan cuti barber. |
| `SettingsController` | Mengatur jam usaha, hari tutup mingguan, dan tanggal libur khusus. |
| `ServiceCostCalculator` | Menghitung total harga dan durasi serta menolak data tidak valid. |
| `BookingAvailabilityService` | Memeriksa jam usaha, hari tutup, shift, istirahat, cuti, dan buffer antarbooking. |
| `ReportController` | Menyaring booking selesai dan menghitung pendapatan. |

## 2.7 Asumsi bisnis

- Jam operasional awal 09.00–21.00 dan satu record `barbershop_settings` dengan `setting_key = main` menyimpan perubahan dari panel admin.
- Buffer default 10 menit ditambahkan setelah durasi layanan.
- Hari tutup mingguan dan tanggal khusus memblokir seluruh slot pada tanggal tersebut.
- Hari barber tanpa shift khusus mengikuti jam usaha; shift dapat menentukan jam kerja dan satu interval istirahat.
- Booking dengan status `pending`, `confirmed`, dan `in_progress` memblokir slot waktu.
- Booking `cancelled` dan `completed` tidak memblokir slot baru.
- Pendapatan laporan hanya menghitung booking `completed`.
- Harga dan durasi transaksi disalin ke `booking_details` saat booking dibuat agar perubahan harga master tidak mengubah riwayat.

## 2.8 Operasional dan jadwal

Selain pengecekan bentrokan booking, proses reservasi membaca jam usaha, hari tutup mingguan, tanggal libur khusus, shift barber, istirahat, dan ketidakhadiran pada tanggal yang dipilih. Jadwal mingguan yang belum diatur mengikuti jam usaha. Perubahan shift, jam usaha, dan penambahan libur/cuti terlebih dahulu memeriksa booking aktif agar tidak menimbulkan reservasi yang tidak valid.

Admin booking menyediakan pencarian kode booking, nama/email pelanggan, nama barber, filter status, rentang tanggal, serta urutan waktu. Pembatalan mandiri pelanggan hanya tersedia untuk booking pending atau confirmed di luar batas waktu pembatalan yang ditetapkan.
