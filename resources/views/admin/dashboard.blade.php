@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<div class="admin-welcome">
    <div>
        <span class="eyebrow">STUDIO CONTROL / OVERVIEW</span>
        <h1 class="admin-welcome-title">Selamat datang, <em>{{ auth()->user()->name }}</em><span class="title-period">.</span></h1>
        <p class="page-subtitle">Satu tempat untuk memantau reservasi, tim, layanan, dan performa De Barba Studio.</p>
    </div>
    <div class="admin-welcome-actions">
        <span class="admin-date"><i class="bi bi-calendar3"></i>{{ now(config('app.timezone'))->translatedFormat('l, d F Y') }}</span>
        <a class="btn btn-brand" href="{{ route('admin.bookings.index') }}">Kelola Booking <i class="bi bi-arrow-up-right ms-1"></i></a>
    </div>
</div>

<div class="dashboard-highlight">
    <div class="dashboard-highlight-copy"><span class="highlight-kicker">TODAY AT THE STUDIO</span><strong>{{ number_format($todayBookings) }} <span>reservasi terjadwal</span></strong><p>Gunakan ringkasan ini untuk melihat aktivitas kunjungan hari ini.</p></div>
    <div class="highlight-mark"><i class="bi bi-calendar2-check"></i></div>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Pelanggan terdaftar', $totalCustomers, 'bi-people', 'CUSTOMER BASE'],
        ['Layanan aktif', $totalServices, 'bi-scissors', 'SERVICE MENU'],
        ['Barber aktif', $totalBarbers, 'bi-person-badge', 'THE TEAM'],
        ['Total reservasi', $totalBookings, 'bi-calendar2-week', 'ALL BOOKINGS'],
        ['Menunggu konfirmasi', $pendingBookings, 'bi-hourglass-split', 'NEEDS ATTENTION'],
        ['Pendapatan bulan ini', 'Rp'.number_format($monthlyIncome, 0, ',', '.'), 'bi-wallet2', 'MONTH TO DATE'],
    ] as [$label, $value, $icon, $caption])
        <div class="col-6 col-xl-4">
            <div class="metric-card premium-metric">
                <div class="metric-top"><span>{{ $label }}</span><i class="metric-icon bi {{ $icon }}"></i></div>
                <div class="metric-value">{{ $value }}</div>
                <div class="metric-caption">{{ $caption }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="section-heading luxe-section-heading">
    <div><span class="eyebrow">WORKSPACE</span><h2 class="section-title">Manage the studio<span class="title-period">.</span></h2><p class="section-note">Akses cepat ke bagian operasional.</p></div>
</div>
<div class="row g-2 mb-4">
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.bookings.index') }}"><span><i class="bi bi-calendar2-check"></i>Kelola booking</span><i class="bi bi-arrow-up-right"></i></a></div>
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.services.index') }}"><span><i class="bi bi-scissors"></i>Atur layanan</span><i class="bi bi-arrow-up-right"></i></a></div>
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.barbers.index') }}"><span><i class="bi bi-person-badge"></i>Atur barber</span><i class="bi bi-arrow-up-right"></i></a></div>
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.reports.index') }}"><span><i class="bi bi-graph-up"></i>Lihat laporan</span><i class="bi bi-arrow-up-right"></i></a></div>
</div>

<div class="surface surface-pad dashboard-activity">
    <div class="section-heading"><div><span class="eyebrow">RECENT ACTIVITY</span><h2 class="section-title">Reservasi terbaru<span class="title-period">.</span></h2><span class="section-note">Delapan aktivitas booking terakhir yang tercatat.</span></div><a class="text-link" href="{{ route('admin.bookings.index') }}">Lihat semua <i class="bi bi-arrow-up-right"></i></a></div>
    @if($latestBookings->isNotEmpty())
        <div class="table-shell"><div class="table-responsive"><table class="table">
            <thead><tr><th>Kode & Pelanggan</th><th>Barber</th><th>Jadwal</th><th>Nilai</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($latestBookings as $booking)
                @php($statusMeta = ['pending' => ['Menunggu', 'status-warning'], 'confirmed' => ['Dikonfirmasi', 'status-info'], 'in_progress' => ['Berlangsung', 'status-live'], 'completed' => ['Selesai', 'status-success'], 'cancelled' => ['Dibatalkan', 'status-muted']])
                <tr>
                    <td><span class="cell-primary">{{ $booking->booking_code }}</span><span class="cell-secondary">{{ $booking->customer->name }}</span></td>
                    <td>{{ $booking->barber->name }}</td>
                    <td>{{ $booking->schedule_at->format('d/m/Y H:i') }}</td>
                    <td class="text-gold fw-bold">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td><span class="status-pill {{ $statusMeta[$booking->status][1] ?? 'status-muted' }}">{{ $statusMeta[$booking->status][0] ?? ucfirst($booking->status) }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table></div></div>
    @else
        <div class="empty-state"><div class="empty-icon"><i class="bi bi-inbox"></i></div><h3>Belum ada aktivitas</h3><p>Booking pelanggan akan muncul di bagian ini.</p></div>
    @endif
</div>
@endsection
