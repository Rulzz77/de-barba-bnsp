# 3. Desain Basis Data

## ERD

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    BARBERS ||--o{ BOOKINGS : melayani
    BOOKINGS ||--|{ BOOKING_DETAILS : memiliki
    SERVICES ||--o{ BOOKING_DETAILS : dipilih

    USERS {
      bigint id PK
      string name
      string email UK
      string phone
      string password
      enum role
    }
    BARBERS {
      bigint id PK
      string name
      string phone
      boolean is_active
    }
    SERVICES {
      bigint id PK
      string name
      int price
      int duration_minutes
      boolean is_active
    }
    BOOKINGS {
      bigint id PK
      bigint user_id FK
      bigint barber_id FK
      string booking_code UK
      datetime schedule_at
      int total_price
      int duration_minutes
      enum status
      string notes
    }
    BOOKING_DETAILS {
      bigint id PK
      bigint booking_id FK
      bigint service_id FK
      int price
      int duration_minutes
    }
```

## Relasi

| Relasi | Kardinalitas | Penjelasan |
|---|---|---|
| User – Booking | 1 : N | Satu pelanggan dapat membuat banyak booking. |
| Barber – Booking | 1 : N | Satu barber dapat melayani banyak booking pada waktu berbeda. |
| Booking – BookingDetail | 1 : N | Satu booking mempunyai satu atau lebih rincian layanan. |
| Service – BookingDetail | 1 : N | Satu layanan dapat dipilih pada banyak rincian booking. |

## Catatan normalisasi dan integritas

- `booking_details` menjadi tabel penghubung transaksi many-to-many antara booking dan layanan.
- Harga dan durasi disimpan sebagai snapshot di `booking_details` agar perubahan master layanan tidak mengubah transaksi historis.
- Foreign key menggunakan aturan restrict pada master layanan/barber/pelanggan yang sudah mempunyai transaksi.
- Indeks gabungan `barber_id`, `schedule_at`, dan `status` membantu pencarian jadwal aktif.
- Indeks `status` dan `schedule_at` mendukung penyaringan laporan.
