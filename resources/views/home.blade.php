@extends('layouts.app')
@section('title', 'De Barba Barbershop')
@section('content')
<div class="home-page">
    <section class="home-hero">
        <div class="home-hero-copy">
            <span class="home-brand-label">DE BARBA BARBERSHOP</span>
            <h1>Potong rambut jadi lebih praktis.</h1>
            <p>Pilih layanan, tentukan barber, lalu ambil jadwal yang tersedia. Reservasi dan riwayat kunjungan tersimpan di akunmu.</p>
            <div class="home-actions">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a class="btn btn-brand" href="{{ route('admin.dashboard') }}">Buka dashboard</a>
                    @else
                        <a class="btn btn-brand" href="{{ route('bookings.create') }}">Buat reservasi</a>
                        <a class="btn btn-outline-brand" href="{{ route('bookings.index') }}">Lihat reservasi saya</a>
                    @endif
                @else
                    <a class="btn btn-brand" href="{{ route('register') }}">Buat reservasi</a>
                    <a class="btn btn-outline-brand" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
            <div class="home-hours">
                <i class="bi bi-clock"></i>
                <span>Jam layanan</span>
                <strong>{{ str_replace(':', '.', config('barbershop.open_time', '09:00')) }}–{{ str_replace(':', '.', config('barbershop.close_time', '21:00')) }} WIB</strong>
            </div>
        </div>
        <div class="home-hero-photo">
            <img src="https://images.unsplash.com/photo-1792523227995-9ac04cf1d94d?auto=format&fit=crop&w=1500&q=80" alt="Suasana interior barbershop">
        </div>
    </section>

    <section class="home-section" id="layanan">
        <div class="home-section-heading">
            <div>
                <h2>Layanan</h2>
                <p>Pilih layanan yang sesuai dengan kebutuhanmu.</p>
            </div>
            @auth
                @if(!auth()->user()->isAdmin())
                    <a href="{{ route('bookings.create') }}">Buat reservasi <i class="bi bi-arrow-right"></i></a>
                @endif
            @else
                <a href="{{ route('register') }}">Buat reservasi <i class="bi bi-arrow-right"></i></a>
            @endauth
        </div>
        <div class="home-card-grid">
            @forelse($services as $service)
                <article class="home-service-card">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description ?: 'Layanan barbershop.' }}</p>
                    <div class="home-card-meta">
                        <strong>Rp{{ number_format($service->price, 0, ',', '.') }}</strong>
                        <span>{{ $service->duration_minutes }} menit</span>
                    </div>
                </article>
            @empty
                <div class="home-empty">Belum ada layanan yang tersedia.</div>
            @endforelse
        </div>
    </section>

    <section class="home-section">
        <div class="home-section-heading">
            <div>
                <h2>Barber kami</h2>
                <p>Kenali barber yang bisa kamu pilih saat reservasi.</p>
            </div>
        </div>
        <div class="home-card-grid home-barber-grid">
            @forelse($barbers as $barber)
                <article class="home-barber-card">
                    <span class="home-barber-avatar">{{ mb_strtoupper(mb_substr($barber->name, 0, 1)) }}</span>
                    <div>
                        <h3>{{ $barber->name }}</h3>
                        <p>Barber De Barba</p>
                    </div>
                </article>
            @empty
                <div class="home-empty">Informasi barber belum tersedia.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection