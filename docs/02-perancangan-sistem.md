# 2. Perancangan Sistem

## Use Case Diagram

```mermaid
flowchart LR
    Customer([Pelanggan])
    Admin([Admin])
    subgraph Sistem De Barba
      UC1((Registrasi / Login))
      UC2((Lihat layanan dan barber))
      UC3((Buat booking))
      UC4((Lihat riwayat booking))
      UC5((Kelola layanan))
      UC6((Kelola barber))
      UC7((Kelola status booking))
      UC8((Lihat laporan))
      UC9((Lihat dashboard))
    end
    Customer --> UC1
    Customer --> UC2
    Customer --> UC3
    Customer --> UC4
    Admin --> UC1
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
```

## Alur booking

```mermaid
sequenceDiagram
    actor P as Pelanggan
    participant W as Web De Barba
    participant V as Validasi Booking
    participant DB as MySQL
    P->>W: Pilih layanan, barber, tanggal, waktu
    W->>DB: Ambil harga dan durasi layanan aktif
    DB-->>W: Data layanan
    W->>V: Hitung harga/durasi dan periksa jadwal
    V->>DB: Periksa booking aktif barber pada tanggal yang sama
    DB-->>V: Daftar jadwal aktif
    alt Jadwal bentrok / di luar jam buka
      V-->>W: Validasi gagal
      W-->>P: Tampilkan pesan dan minta pilih jadwal lain
    else Jadwal tersedia
      V-->>W: Jadwal valid
      W->>DB: Simpan booking dan detail dalam transaksi database
      DB-->>W: Booking tersimpan
      W-->>P: Tampilkan kode booking dan riwayat
    end
```

## Activity Diagram status booking

```mermaid
stateDiagram-v2
    [*] --> Pending
    Pending --> Confirmed: Admin konfirmasi
    Pending --> Cancelled: Admin batalkan
    Confirmed --> InProgress: Admin mulai layanan
    Confirmed --> Cancelled: Admin batalkan
    InProgress --> Completed: Admin selesaikan
    Completed --> [*]
    Cancelled --> [*]
```

## Class/komponen utama

- `User`: identitas akun admin dan pelanggan.
- `Service`: master layanan dan tarif/durasi.
- `Barber`: master barber.
- `Booking`: transaksi reservasi, jadwal, total harga/durasi, dan status.
- `BookingDetail`: rincian layanan yang dipilih dalam booking, termasuk snapshot harga/durasi.
- `ServiceCostCalculator`: algoritma perhitungan total harga dan durasi.
- `BookingAvailabilityService`: aturan jam operasional dan bentrokan jadwal.
