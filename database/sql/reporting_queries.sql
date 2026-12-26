-- 1. Rekap pendapatan per tanggal dari transaksi selesai.
SELECT
    DATE(b.schedule_at) AS tanggal,
    COUNT(*) AS jumlah_booking,
    SUM(b.total_price) AS total_pendapatan
FROM bookings AS b
WHERE b.status = 'completed'
GROUP BY DATE(b.schedule_at)
ORDER BY tanggal DESC;

-- 2. Layanan yang paling sering dipilih.
SELECT
    s.id,
    s.name AS nama_layanan,
    COUNT(*) AS jumlah_pemilihan
FROM booking_details AS bd
INNER JOIN bookings AS b ON b.id = bd.booking_id
INNER JOIN services AS s ON s.id = bd.service_id
WHERE b.status IN ('confirmed', 'in_progress', 'completed')
GROUP BY s.id, s.name
ORDER BY jumlah_pemilihan DESC, s.name ASC;

-- 3. Detail booking beserta pelanggan, barber, dan layanan.
SELECT
    b.booking_code,
    u.name AS nama_pelanggan,
    br.name AS nama_barber,
    s.name AS nama_layanan,
    bd.price AS harga_saat_booking,
    b.schedule_at,
    b.status
FROM bookings AS b
INNER JOIN users AS u ON u.id = b.user_id
INNER JOIN barbers AS br ON br.id = b.barber_id
INNER JOIN booking_details AS bd ON bd.booking_id = b.id
INNER JOIN services AS s ON s.id = bd.service_id
ORDER BY b.schedule_at DESC;
