@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Control room</span><h1 class="page-title">Ringkasan operasional.</h1><p class="page-subtitle">Pantau aktivitas reservasi, tim barber, layanan, dan pendapatan De Barba.</p></div>
    <span class="surface-soft px-3 py-2 small muted"><i class="bi bi-calendar3 text-gold me-2"></i>{{ now()->format('d/m/Y') }}</span>
</div>

<div class="row g-3 mb-4">
    @foreach([['Pelanggan', $totalCustomers, 'bi-people'], ['Layanan aktif', $totalServices, 'bi-scissors'], ['Barber aktif', $totalBarbers, 'bi-person-badge'], ['Total booking', $totalBookings, 'bi-calendar2-week'], ['Menunggu', $pendingBookings, 'bi-hourglass-split'], ['Pendapatan selesai', 'Rp'.number_format($totalIncome, 0, ',', '.'), 'bi-wallet2']] as [$label, $value, $icon])
        <div class="col-6 col-xl-4"><div class="metric-card"><div class="metric-top"><span>{{ $label }}</span><i class="metric-icon bi {{ $icon }}"></i></div><div class="metric-value">{{ $value }}</div></div></div>
    @endforeach
</div>

<div class="section-heading"><div><span class="eyebrow">Quick access</span><h2 class="section-title">Menu pengelolaan</h2></div></div>
<div class="row g-2 mb-4">
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.bookings.index') }}"><span><i class="bi bi-calendar2-check"></i>Kelola booking</span><i class="bi bi-arrow-up-right"></i></a></div>
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.services.index') }}"><span><i class="bi bi-scissors"></i>Atur layanan</span><i class="bi bi-arrow-up-right"></i></a></div>
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.barbers.index') }}"><span><i class="bi bi-person-badge"></i>Atur barber</span><i class="bi bi-arrow-up-right"></i></a></div>
    <div class="col-sm-6 col-xl-3"><a class="quick-link" href="{{ route('admin.reports.index') }}"><span><i class="bi bi-graph-up"></i>Lihat laporan</span><i class="bi bi-arrow-up-right"></i></a></div>
</div>

<div class="surface surface-pad">
    <div class="section-heading"><div><span class="eyebrow">Latest activity</span><h2 class="section-title">Booking terbaru</h2><span class="section-note">Delapan transaksi paling baru.</span></div><a class="btn btn-quiet btn-sm" href="{{ route('admin.bookings.index') }}">Lihat semua <i class="bi bi-arrow-right ms-1"></i></a></div>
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
