@extends('layouts.app')
@section('title', 'Booking Saya')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Area pelanggan</span><h1 class="page-title">Booking saya.</h1><p class="page-subtitle">Pantau jadwal kunjungan dan riwayat reservasi yang terhubung dengan akunmu.</p></div>
    <a href="{{ route('bookings.create') }}" class="btn btn-brand btn-lg"><i class="bi bi-plus-lg me-2"></i>Booking Baru</a>
</div>

<div class="surface surface-pad">
    <div class="section-heading mb-3"><div><h2 class="section-title">Riwayat reservasi</h2><span class="section-note">Daftar booking milik akun ini.</span></div><span class="small-kicker"><i class="bi bi-shield-check text-gold me-1"></i>Privat</span></div>
    @if($bookings->count())
        <div class="table-shell">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Kode Booking</th><th>Jadwal</th><th>Barber</th><th>Layanan</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach($bookings as $booking)
                        @php($statusMeta = ['pending' => ['Menunggu', 'status-warning'], 'confirmed' => ['Dikonfirmasi', 'status-info'], 'in_progress' => ['Sedang berlangsung', 'status-live'], 'completed' => ['Selesai', 'status-success'], 'cancelled' => ['Dibatalkan', 'status-muted']])
                        <tr>
                            <td><span class="cell-primary">{{ $booking->booking_code }}</span><span class="cell-secondary">{{ $booking->created_at->format('d M Y') }}</span></td>
                            <td><span class="cell-primary">{{ $booking->schedule_at->format('d/m/Y') }}</span><span class="cell-secondary">{{ $booking->schedule_at->format('H:i') }} WIB</span></td>
                            <td>{{ $booking->barber->name }}</td>
                            <td>{{ $booking->services->pluck('name')->join(', ') }}</td>
                            <td class="text-gold fw-bold">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td><span class="status-pill {{ $statusMeta[$booking->status][1] ?? 'status-muted' }}">{{ $statusMeta[$booking->status][0] ?? ucfirst($booking->status) }}</span></td>
                            <td>
                                @if(in_array($booking->status, ['pending', 'confirmed'], true) && $booking->schedule_at->greaterThan(now()->addMinutes((int) config('barbershop.booking_cancellation_cutoff_minutes', 60))))
                                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan reservasi {{ $booking->booking_code }}?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-danger-soft" type="submit">Batalkan</button>
                                    </form>
                                @else
                                    <span class="muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $bookings->links() }}
    @else
        <div class="empty-state"><div class="empty-icon"><i class="bi bi-calendar2-plus"></i></div><h3>Belum ada reservasi</h3><p>Booking pertamamu akan muncul di sini. Pilih layanan dan waktu yang paling nyaman.</p><a href="{{ route('bookings.create') }}" class="btn btn-brand">Buat Booking Pertama</a></div>
    @endif
</div>
@endsection
