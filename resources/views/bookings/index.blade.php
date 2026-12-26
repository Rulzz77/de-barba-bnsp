@extends('layouts.app')
@section('title', 'Booking Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><p class="text-gold small mb-1">RIWAYAT RESERVASI</p><h1 class="h3 mb-0">Booking Saya</h1></div><a href="{{ route('bookings.create') }}" class="btn btn-gold">+ Booking Baru</a></div>
<div class="panel p-3 p-md-4"><div class="table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Jadwal</th><th>Barber</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td class="fw-semibold">{{ $booking->booking_code }}</td><td>{{ $booking->schedule_at->format('d/m/Y H:i') }}</td><td>{{ $booking->barber->name }}</td><td>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td><td><span class="badge badge-soft">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td></tr>@empty<tr><td colspan="5" class="text-center muted py-4">Belum ada booking.</td></tr>@endforelse
</tbody></table></div>{{ $bookings->links() }}</div>
@endsection
