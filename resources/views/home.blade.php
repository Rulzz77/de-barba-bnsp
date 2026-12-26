@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero rounded-4 px-3 px-md-5">
    <span class="badge badge-soft mb-3">BARBERSHOP BOOKING SYSTEM</span>
    <h1 class="display-5 fw-bold mb-3">Tampil rapi,<br><span class="text-gold">tanpa antre lama.</span></h1>
    <p class="muted col-lg-7 mb-4">Pilih layanan, barber, dan jadwal yang tersedia. Sistem akan menghitung biaya dan memeriksa ketersediaan jadwal secara otomatis.</p>
    @auth<a class="btn btn-gold btn-lg" href="{{ route('bookings.create') }}">Buat Booking</a>@else<a class="btn btn-gold btn-lg" href="{{ route('register') }}">Mulai Booking</a>@endauth
</section>
<section class="mt-4">
    <div class="d-flex justify-content-between align-items-end mb-3"><div><p class="text-gold small mb-1">PILIHAN KAMI</p><h2 class="h3 mb-0">Layanan</h2></div></div>
    <div class="row g-3">
        @forelse($services as $service)
            <div class="col-md-4"><div class="panel h-100 p-4"><h3 class="h5">{{ $service->name }}</h3><p class="muted small">{{ $service->description ?: 'Layanan perawatan rambut.' }}</p><div class="d-flex justify-content-between mt-4"><strong class="text-gold">Rp{{ number_format($service->price, 0, ',', '.') }}</strong><span class="muted small">{{ $service->duration_minutes }} menit</span></div></div></div>
        @empty<div class="col-12"><div class="panel p-4 muted">Belum ada layanan aktif.</div></div>@endforelse
    </div>
</section>
<section class="mt-5"><h2 class="h3 mb-3">Barber kami</h2><div class="row g-3">
    @forelse($barbers as $barber)<div class="col-sm-6 col-md-4"><div class="panel p-3"><strong>{{ $barber->name }}</strong><div class="muted small">Barber De Barba</div></div></div>@empty<div class="col-12 muted">Belum ada barber aktif.</div>@endforelse
</div></section>
@endsection
