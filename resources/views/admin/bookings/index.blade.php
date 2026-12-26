@extends('layouts.app')
@section('title', 'Kelola Booking')
@section('content')
<div class="mb-4"><p class="text-gold small mb-1">TRANSAKSI</p><h1 class="h3">Kelola Booking</h1></div>
<div class="panel p-3 p-md-4"><form method="GET" class="row g-2 mb-3"><div class="col-md-4"><select class="form-select" name="status"><option value="">Semua status</option>@foreach(\App\Models\Booking::STATUSES as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_',' ',ucfirst($status)) }}</option>@endforeach</select></div><div class="col-auto"><button class="btn btn-outline-gold">Filter</button></div></form>
<div class="table-responsive"><table class="table"><thead><tr><th>Kode & Pelanggan</th><th>Jadwal</th><th>Barber</th><th>Layanan</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td><strong>{{ $booking->booking_code }}</strong><small class="d-block muted">{{ $booking->customer->name }}</small></td><td>{{ $booking->schedule_at->format('d/m/Y H:i') }}</td><td>{{ $booking->barber->name }}</td><td>{{ $booking->services->pluck('name')->join(', ') }}</td><td>Rp{{ number_format($booking->total_price,0,',','.') }}</td><td><span class="badge badge-soft">{{ str_replace('_',' ',ucfirst($booking->status)) }}</span></td><td>
@php($next = ['pending'=>['confirmed'=>'Konfirmasi','cancelled'=>'Batalkan'],'confirmed'=>['in_progress'=>'Mulai'],'in_progress'=>['completed'=>'Selesaikan']][$booking->status] ?? [])
@if($next)<div class="d-flex gap-1 flex-wrap">@foreach($next as $status => $label)<form method="POST" action="{{ route('admin.bookings.status',$booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status }}"><button class="btn btn-sm {{ $status === 'cancelled' ? 'btn-outline-danger' : 'btn-gold' }}">{{ $label }}</button></form>@endforeach</div>@else<span class="muted small">Selesai</span>@endif
</td></tr>@empty<tr><td colspan="7" class="muted text-center">Belum ada booking.</td></tr>@endforelse</tbody></table></div>{{ $bookings->links() }}</div>
@endsection
