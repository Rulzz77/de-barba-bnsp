@extends('layouts.admin')
@section('title', 'Kelola Booking')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Operasional</span><h1 class="page-title">Kelola booking.</h1><p class="page-subtitle">Cari reservasi berdasarkan pelanggan, kode, barber, tanggal, atau status.</p></div>
</div>
<div class="surface surface-pad">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div><h2 class="section-title">Daftar reservasi</h2><span class="section-note">Perubahan status mengikuti urutan proses booking.</span></div>
    </div>
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-12 col-lg-4">
            <label class="form-label" for="booking-search">Pencarian</label>
            <input class="form-control" id="booking-search" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Kode, nama/email pelanggan, barber">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="booking-status">Status</label>
            <select class="form-select" id="booking-status" name="status">
                <option value="">Semua status</option>
                @foreach(\App\Models\Booking::STATUSES as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="date-from">Dari tanggal</label>
            <input class="form-control" id="date-from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="date-to">Sampai tanggal</label>
            <input class="form-control" id="date-to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
        </div>
        <div class="col-6 col-lg-1">
            <label class="form-label" for="booking-sort">Urutan</label>
            <select class="form-select" id="booking-sort" name="sort">
                <option value="desc" @selected(($filters['sort'] ?? 'desc') === 'desc')>Terbaru</option>
                <option value="asc" @selected(($filters['sort'] ?? '') === 'asc')>Terlama</option>
            </select>
        </div>
        <div class="col-12 col-lg-1 d-grid">
            <button class="btn btn-brand" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
        <div class="col-12"><a class="small text-decoration-none" href="{{ route('admin.bookings.index') }}">Reset filter</a></div>
    </form>
    @if($bookings->count())
        <div class="table-shell"><div class="table-responsive"><table class="table">
            <thead><tr><th>Kode / Pelanggan</th><th>Jadwal</th><th>Barber</th><th>Layanan</th><th>Total</th><th>Status</th><th>Tindakan</th></tr></thead>
            <tbody>
            @foreach($bookings as $booking)
                @php($statusMeta = ['pending' => ['Menunggu', 'status-warning'], 'confirmed' => ['Dikonfirmasi', 'status-info'], 'in_progress' => ['Berlangsung', 'status-live'], 'completed' => ['Selesai', 'status-success'], 'cancelled' => ['Dibatalkan', 'status-muted']])
                @php($next = ['pending' => ['confirmed' => 'Konfirmasi', 'cancelled' => 'Batalkan'], 'confirmed' => ['in_progress' => 'Mulai layanan', 'cancelled' => 'Batalkan'], 'in_progress' => ['completed' => 'Selesaikan']][$booking->status] ?? [])
                <tr>
                    <td><span class="cell-primary">{{ $booking->booking_code }}</span><span class="cell-secondary">{{ $booking->customer->name }}</span></td>
                    <td><span class="cell-primary">{{ $booking->schedule_at->format('d/m/Y') }}</span><span class="cell-secondary">{{ $booking->schedule_at->format('H:i') }} WIB</span></td>
                    <td>{{ $booking->barber->name }}</td>
                    <td>{{ $booking->services->pluck('name')->join(', ') }}</td>
                    <td class="text-gold fw-bold">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td><span class="status-pill {{ $statusMeta[$booking->status][1] ?? 'status-muted' }}">{{ $statusMeta[$booking->status][0] ?? ucfirst($booking->status) }}</span></td>
                    <td>
                        @if($next)
                            <div class="d-flex flex-wrap gap-1">@foreach($next as $status => $label)<form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Ubah status booking menjadi {{ $label }}?')">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status }}"><button class="btn btn-sm {{ $status === 'cancelled' ? 'btn-danger-soft' : 'btn-brand' }}" type="submit">{{ $label }}</button></form>@endforeach</div>
                        @else
                            <span class="muted small">Tidak ada tindakan</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div></div>
        {{ $bookings->links() }}
    @else
        <div class="empty-state"><div class="empty-icon"><i class="bi bi-calendar-x"></i></div><h3>Tidak ada booking ditemukan</h3><p>Belum ada reservasi untuk filter yang dipilih.</p><a class="btn btn-quiet" href="{{ route('admin.bookings.index') }}">Reset filter</a></div>
    @endif
</div>
@endsection
