@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero-section">
    <div class="hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Barbershop booking experience</span>
            <h1 class="hero-title">Good hair.<br><span>Good day.</span></h1>
            <p class="hero-description">Temukan gaya yang paling pas, pilih barber andalan, lalu tentukan waktu kunjunganmu. Reservasi lebih praktis, jadwal lebih teratur.</p>
            <div class="hero-actions">
                @auth
                    <a class="btn btn-brand btn-lg" href="{{ route('bookings.create') }}">Buat Reservasi <i class="bi bi-arrow-up-right ms-2"></i></a>
                @else
                    <a class="btn btn-brand btn-lg" href="{{ route('register') }}">Mulai Reservasi <i class="bi bi-arrow-up-right ms-2"></i></a>
                @endauth
                <a class="btn btn-quiet btn-lg" href="#layanan">Lihat Layanan</a>
            </div>
            <div class="d-flex align-items-center gap-2 mt-4 small-kicker"><i class="bi bi-shield-check text-gold"></i> Reservasi tercatat dan jadwal diperiksa otomatis.</div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="hero-emblem"><div class="hero-emblem-inner">DB</div></div>
            <div class="hero-art-note"><strong>DETAIL MATTERS</strong>Clean cut. Confident look.</div>
        </div>
    </div>
</section>

<div class="trust-row">
    <div class="trust-item"><i class="bi bi-calendar2-check"></i><div><strong>Atur jadwal sendiri</strong><span>Pilih hari dan jam kunjungan.</span></div></div>
    <div class="trust-item"><i class="bi bi-person-check"></i><div><strong>Pilih barber favorit</strong><span>Kenali barber yang tersedia.</span></div></div>
    <div class="trust-item"><i class="bi bi-receipt"></i><div><strong>Harga transparan</strong><span>Biaya dihitung dari layanan.</span></div></div>
</div>

<section class="mt-5 pt-2" id="layanan">
    <div class="section-heading">
        <div><span class="eyebrow">Made for your style</span><h2 class="section-title">Layanan pilihan</h2></div>
        <span class="section-note">Pilih yang sesuai kebutuhanmu.</span>
    </div>
    <div class="row g-3">
        @forelse($services as $service)
            <div class="col-md-6 col-xl-4">
                <article class="service-card">
                    <span class="service-icon"><i class="bi bi-scissors"></i></span>
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description ?: 'Perawatan rambut dengan hasil rapi dan detail.' }}</p>
                    <div class="service-meta">
                        <span class="service-price">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
                        <span class="service-duration"><i class="bi bi-clock me-1"></i>{{ $service->duration_minutes }} menit</span>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="surface-flat empty-state"><div class="empty-icon"><i class="bi bi-scissors"></i></div><h3>Layanan sedang disiapkan</h3><p>Daftar layanan akan tampil di sini setelah admin menambahkannya.</p></div></div>
        @endforelse
    </div>
</section>

<section class="mt-5 pt-2">
    <div class="section-heading"><div><span class="eyebrow">The hands behind the cut</span><h2 class="section-title">Barber kami</h2></div><span class="section-note">Pilih barber saat membuat reservasi.</span></div>
    <div class="row g-3">
        @forelse($barbers as $barber)
            <div class="col-sm-6 col-lg-4"><div class="barber-card"><span class="barber-avatar">{{ mb_strtoupper(mb_substr($barber->name, 0, 1)) }}</span><div><div class="barber-name">{{ $barber->name }}</div><div class="barber-caption">Barber · De Barba Studio</div></div><i class="bi bi-check-circle ms-auto text-gold"></i></div></div>
        @empty
            <div class="col-12"><div class="surface-soft p-4 muted small">Informasi barber akan ditampilkan setelah data tersedia.</div></div>
        @endforelse
    </div>
</section>

<section class="surface-gold p-4 p-md-5 mt-5 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
    <div><span class="eyebrow">Your next fresh look</span><h2 class="section-title mt-2">Siap untuk potongan berikutnya?</h2><p class="page-subtitle mt-2">Pilih layanan dan waktu yang paling nyaman buatmu.</p></div>
    @auth<a class="btn btn-brand btn-lg" href="{{ route('bookings.create') }}">Booking Sekarang <i class="bi bi-arrow-right ms-2"></i></a>@else<a class="btn btn-brand btn-lg" href="{{ route('register') }}">Buat Akun <i class="bi bi-arrow-right ms-2"></i></a>@endauth
</section>
@endsection
