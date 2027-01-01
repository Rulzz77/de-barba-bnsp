@extends('layouts.admin')
@section('title', 'Laporan Pendapatan')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Analitik sederhana</span><h1 class="page-title">Laporan pendapatan.</h1><p class="page-subtitle">Ringkasan nilai booking yang telah selesai berdasarkan rentang tanggal.</p></div>
</div>
<div class="surface surface-pad mb-3">
    <div class="section-heading mb-3"><div><h2 class="section-title">Filter periode</h2><span class="section-note">Pilih rentang tanggal untuk menyaring laporan.</span></div></div>
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4"><label class="form-label" for="start_date">Dari tanggal</label><input class="form-control" id="start_date" type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}"></div>
        <div class="col-md-4"><label class="form-label" for="end_date">Sampai tanggal</label><input class="form-control" id="end_date" type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}"></div>
        <div class="col-md-4 d-flex gap-2"><button class="btn btn-brand" type="submit"><i class="bi bi-funnel me-1"></i>Terapkan</button><a class="btn btn-quiet" href="{{ route('admin.reports.index') }}">Reset</a></div>
    </form>
</div>
<div class="surface-gold p-4 p-md-5 mb-4">
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <div><span class="small-kicker">Total pendapatan · Booking selesai</span><div class="metric-value text-gold mt-2">Rp{{ number_format($totalIncome, 0, ',', '.') }}</div><p class="muted small mb-0 mt-2">Total berdasarkan transaksi dengan status selesai.</p></div>
        <span class="booking-aside-mark"><i class="bi bi-wallet2"></i></span>
    </div>
</div>
<div class="surface surface-pad">
    <div class="section-heading"><div><h2 class="section-title">Rincian transaksi</h2><span class="section-note">{{ $bookings->total() }} transaksi pada periode yang dipilih.</span></div></div>
    @if($bookings->count())
        <div class="table-shell"><div class="table-responsive"><table class="table">
            <thead><tr><th>Kode booking</th><th>Pelanggan</th><th>Barber</th><th>Tanggal selesai</th><th class="text-end">Nilai</th></tr></thead>
            <tbody>@foreach($bookings as $booking)
                <tr><td class="cell-primary">{{ $booking->booking_code }}</td><td>{{ $booking->customer->name }}</td><td>{{ $booking->barber->name }}</td><td>{{ $booking->schedule_at->format('d/m/Y') }}</td><td class="text-end text-gold fw-bold">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td></tr>
            @endforeach</tbody>
        </table></div></div>
        {{ $bookings->links() }}
    @else
        <div class="empty-state"><div class="empty-icon"><i class="bi bi-receipt"></i></div><h3>Belum ada transaksi selesai</h3><p>Transaksi dengan status selesai akan tercatat di laporan ini.</p></div>
    @endif
</div>
@endsection
