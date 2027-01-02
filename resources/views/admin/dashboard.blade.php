@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="admin-page-heading">
    <div>
        <h1>Dashboard</h1>
        <p>Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan aktivitas De Barba.</p>
    </div>
    <span class="admin-page-date">{{ now(config('app.timezone'))->translatedFormat('l, d F Y') }}</span>
</div>

<div class="admin-metrics">
    <div class="admin-metric">
        <span>Total booking</span>
        <strong>{{ number_format($totalBookings) }}</strong>
    </div>
    <div class="admin-metric">
        <span>Menunggu konfirmasi</span>
        <strong>{{ number_format($pendingBookings) }}</strong>
    </div>
    <div class="admin-metric">
        <span>Booking hari ini</span>
        <strong>{{ number_format($todayBookings) }}</strong>
    </div>
    <div class="admin-metric">
        <span>Pelanggan terdaftar</span>
        <strong>{{ number_format($totalCustomers) }}</strong>
    </div>
    <div class="admin-metric">
        <span>Layanan aktif</span>
        <strong>{{ number_format($totalServices) }}</strong>
    </div>
    <div class="admin-metric">
        <span>Barber aktif</span>
        <strong>{{ number_format($totalBarbers) }}</strong>
    </div>
    <div class="admin-metric admin-metric-income">
        <span>Pendapatan bulan ini</span>
        <strong>Rp{{ number_format($monthlyIncome, 0, ',', '.') }}</strong>
    </div>
</div>

<section class="admin-panel">
    <div class="admin-panel-heading">
        <div>
            <h2>Booking terbaru</h2>
            <p>Delapan booking terakhir yang dibuat pelanggan.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>

    @if($latestBookings->isNotEmpty())
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>Kode booking</th>
                        <th>Pelanggan</th>
                        <th>Barber</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestBookings as $booking)
                        @php($statusMeta = ['pending' => ['Menunggu', 'status-warning'], 'confirmed' => ['Dikonfirmasi', 'status-info'], 'in_progress' => ['Berlangsung', 'status-live'], 'completed' => ['Selesai', 'status-success'], 'cancelled' => ['Dibatalkan', 'status-muted']])
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->customer->name }}</td>
                            <td>{{ $booking->barber->name }}</td>
                            <td>{{ $booking->schedule_at->format('d/m/Y H:i') }}</td>
                            <td>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td><span class="status-pill {{ $statusMeta[$booking->status][1] ?? 'status-muted' }}">{{ $statusMeta[$booking->status][0] ?? ucfirst($booking->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="admin-empty">Belum ada booking yang masuk.</div>
    @endif
</section>
@endsection