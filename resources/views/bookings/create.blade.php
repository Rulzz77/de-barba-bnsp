@extends('layouts.app')
@section('title', 'Buat Booking')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="panel p-4 p-md-5"><p class="text-gold small mb-1">RESERVASI</p><h1 class="h3 mb-4">Buat booking baru</h1>
<form method="POST" action="{{ route('bookings.store') }}">@csrf
<div class="mb-4"><label class="form-label">Pilih layanan</label>@forelse($services as $service)<label class="panel p-3 mb-2 d-flex align-items-center justify-content-between gap-3"><span><strong>{{ $service->name }}</strong><small class="d-block muted">{{ $service->duration_minutes }} menit</small></span><span class="d-flex align-items-center gap-3"><strong class="text-gold">Rp{{ number_format($service->price, 0, ',', '.') }}</strong><input class="form-check-input" type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, old('service_ids', [])))></span></label>@empty<p class="muted">Belum ada layanan tersedia.</p>@endforelse</div>
<div class="mb-3"><label class="form-label">Pilih barber</label><select class="form-select" name="barber_id" required><option value="">Pilih barber</option>@foreach($barbers as $barber)<option value="{{ $barber->id }}" @selected(old('barber_id') == $barber->id)>{{ $barber->name }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Tanggal dan waktu</label><input class="form-control" type="datetime-local" name="schedule_at" value="{{ old('schedule_at') }}" min="{{ now()->addMinutes(30)->format('Y-m-d\TH:i') }}" required><small class="muted">Jam operasional 09.00–21.00 WIB. Durasi dan ketersediaan diperiksa kembali oleh server.</small></div>
<div class="mb-4"><label class="form-label">Catatan (opsional)</label><textarea class="form-control" name="notes" rows="3" maxlength="500" placeholder="Contoh: potongan rapi, bagian samping tipis">{{ old('notes') }}</textarea></div>
<div class="d-flex gap-2"><button class="btn btn-gold">Simpan Booking</button><a class="btn btn-outline-gold" href="{{ route('bookings.index') }}">Batal</a></div></form></div></div></div>
@endsection
