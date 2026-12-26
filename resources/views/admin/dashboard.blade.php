@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-4"><p class="text-gold small mb-1">AREA ADMIN</p><h1 class="h3 mb-1">Dashboard</h1><p class="muted">Ringkasan aktivitas operasional De Barba.</p></div>
<div class="row g-3 mb-4">
@foreach([['Pelanggan', $totalCustomers], ['Layanan Aktif', $totalServices], ['Barber Aktif', $totalBarbers], ['Total Booking', $totalBookings], ['Menunggu', $pendingBookings], ['Pendapatan Selesai', 'Rp'.number_format($totalIncome,0,',','.')] ] as [$label,$value])
<div class="col-6 col-lg-4"><div class="panel p-3 p-md-4 h-100"><div class="muted small">{{ $label }}</div><div class="metric text-gold">{{ $value }}</div></div></div>
@endforeach
</div>
<div class="d-flex flex-wrap gap-2 mb-3"><a class="btn btn-outline-gold" href="{{ route('admin.services.index') }}">Kelola Layanan</a><a class="btn btn-outline-gold" href="{{ route('admin.barbers.index') }}">Kelola Barber</a><a class="btn btn-outline-gold" href="{{ route('admin.bookings.index') }}">Kelola Booking</a><a class="btn btn-gold" href="{{ route('admin.reports.index') }}">Lihat Laporan</a></div>
<div class="panel p-3 p-md-4"><h2 class="h5 mb-3">Booking terbaru</h2><div class="table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Barber</th><th>Jadwal</th><th>Status</th></tr></thead><tbody>@forelse($latestBookings as $booking)<tr><td>{{ $booking->booking_code }}</td><td>{{ $booking->customer->name }}</td><td>{{ $booking->barber->name }}</td><td>{{ $booking->schedule_at->format('d/m/Y H:i') }}</td><td><span class="badge badge-soft">{{ str_replace('_',' ',ucfirst($booking->status)) }}</span></td></tr>@empty<tr><td colspan="5" class="muted text-center">Belum ada transaksi.</td></tr>@endforelse</tbody></table></div></div>
@endsection
