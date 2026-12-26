# 2. Perancangan Sistem

## Use Case Diagram

~~~mermaid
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
~~~

## Alur booking

~~~mermaid
sequenceDiagram
    actor P as Pelanggan
    participant W as Web De Barba
    participant V as Validasi Booking
    participant DB as MySQL
    P->>W: Pilih layanan, barber, tanggal, waktu
    W->>DB: Baca barber dan layanan aktif
    DB-->>W: Data master
    W->>V: Hitung harga/durasi dan periksa jadwal
    V->>DB: Kunci barber dan layanan dalam transaksi
    V->>DB: Periksa booking aktif yang beririsan
    DB-->>V: Hasil pemeriksaan jadwal
    alt Data tidak aktif / jadwal bentrok / di luar jam buka
      V-->>W: Batalkan transaksi dan kembalikan validasi
      W-->>P: Tampilkan pesan dan minta pilih data lain
    else Jadwal tersedia
      V-->>W: Jadwal valid
      W->>DB: Simpan booking dan snapshot detail layanan
      DB-->>W: Booking tersimpan
      W-->>P: Tampilkan kode booking dan riwayat
    end
~~~

## Activity Diagram status booking

~~~mermaid
stateDiagram-v2
    [*] --> Pending
    Pending --> Confirmed: Admin konfirmasi
    Pending --> Cancelled: Admin batalkan
    Confirmed --> InProgress: Admin mulai layanan
    Confirmed --> Cancelled: Admin batalkan
    InProgress --> Completed: Admin selesaikan
    Completed --> [*]
    Cancelled --> [*]
~~~

Setiap perubahan status memuat ulang record dengan lockForUpdate() di dalam transaksi. Status terkini diperiksa kembali sebelum transisi disimpan, sehingga permintaan admin yang datang bersamaan tidak dapat melewati urutan proses menggunakan data lama.

## Class/komponen utama

- User: identitas akun admin dan pelanggan.
- Service: master layanan dan tarif/durasi.
- Barber: master barber.
- Booking: transaksi reservasi, jadwal, total harga/durasi, dan status.
- BookingDetail: rincian layanan yang dipilih dalam booking, termasuk snapshot harga/durasi.
- ServiceCostCalculator: algoritma perhitungan total harga dan durasi.
- BookingAvailabilityService: aturan jam operasional dan bentrokan jadwal.
