@extends('layouts.app')
@section('title', 'De Barba Studio')
@section('content')
<section class="hero-section">
    <div class="hero-grid">
        <div class="hero-copy">
            <div class="hero-overline"><span class="hero-overline-line"></span><span>THE MODERN GENTLEMAN'S RITUAL</span></div>
            <h1 class="hero-title">A sharper look.<br><em>A stronger presence.</em></h1>
            <p class="hero-description">Bukan sekadar potong rambut. Nikmati pengalaman grooming yang dibuat dengan ketelitian, karakter, dan perhatian pada setiap detail.</p>
            <div class="hero-actions">
                @auth
                    <a class="btn btn-brand btn-lg" href="{{ route('bookings.create') }}">Reservasi Sekarang <i class="bi bi-arrow-up-right ms-2"></i></a>
                @else
                    <a class="btn btn-brand btn-lg" href="{{ route('register') }}">Mulai Pengalaman <i class="bi bi-arrow-up-right ms-2"></i></a>
                @endauth
                <a class="btn btn-outline-luxe btn-lg" href="#layanan">Jelajahi Layanan</a>
            </div>
            <div class="hero-assurance"><i class="bi bi-shield-check"></i><span>Jadwal terverifikasi · Harga transparan · Reservasi personal</span></div>
        </div>
        <div class="hero-visual">
            <img src="https://images.unsplash.com/photo-1792523227995-9ac04cf1d94d?auto=format&fit=crop&w=1800&q=85" alt="Interior barbershop premium dengan kursi barber hitam dan aksen emas" fetchpriority="high">
            <div class="hero-photo-overlay"></div>
            <div class="hero-image-label"><span class="image-label-index">01 / THE STUDIO</span><strong>Where details<br>make the difference.</strong><span>DE BARBA · GROOMING STUDIO</span></div>
            <div class="hero-vertical-mark">PRECISION · STYLE · CHARACTER</div>
        </div>
    </div>
    <div class="hero-bottomline"><span>AN EXPERIENCE, NOT JUST A HAIRCUT</span><span>EST. DE BARBA STUDIO <i class="bi bi-arrow-down-right"></i></span></div>
</section>

<section class="studio-promise" aria-label="Keunggulan De Barba">
    <div class="promise-item"><span class="promise-index">01</span><div><strong>Precision in every cut</strong><span>Detail yang dikerjakan dengan teliti.</span></div></div>
    <div class="promise-item"><span class="promise-index">02</span><div><strong>Your time matters</strong><span>Reservasi dan jadwal lebih tertata.</span></div></div>
    <div class="promise-item"><span class="promise-index">03</span><div><strong>Service with character</strong><span>Pengalaman personal di setiap kunjungan.</span></div></div>
</section>

<section class="content-section" id="layanan">
    <div class="section-heading luxe-section-heading">
        <div><span class="eyebrow">CURATED FOR YOUR STYLE</span><h2 class="section-title">The grooming menu<span class="title-period">.</span></h2><p class="section-note">Layanan pilihan untuk tampilan yang bersih, rapi, dan berkarakter.</p></div>
        @auth
            <a class="text-link" href="{{ route('bookings.create') }}">Pilih layanan <i class="bi bi-arrow-up-right"></i></a>
        @else
            <a class="text-link" href="{{ route('register') }}">Mulai reservasi <i class="bi bi-arrow-up-right"></i></a>
        @endauth
    </div>
    <div class="row g-3">
        @forelse($services as $index => $service)
            <div class="col-md-6 col-xl-4">
                <article class="service-card">
                    <div class="service-card-top"><span class="service-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><span class="service-icon"><i class="bi bi-scissors"></i></span></div>
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description ?: 'Perawatan dengan hasil rapi dan perhatian pada detail.' }}</p>
                    <div class="service-meta"><span class="service-price">Rp{{ number_format($service->price, 0, ',', '.') }}</span><span class="service-duration"><i class="bi bi-clock me-1"></i>{{ $service->duration_minutes }} menit</span></div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="surface-flat empty-state"><div class="empty-icon"><i class="bi bi-scissors"></i></div><h3>Layanan sedang disiapkan</h3><p>Daftar layanan akan tampil setelah admin menambahkan layanan aktif.</p></div></div>
        @endforelse
    </div>
</section>

<section class="content-section barber-section">
    <div class="section-heading luxe-section-heading">
        <div><span class="eyebrow">THE CRAFTSMEN</span><h2 class="section-title">Meet your barber<span class="title-period">.</span></h2><p class="section-note">Pilih barber yang paling sesuai dengan gaya dan jadwalmu.</p></div>
    </div>
    <div class="row g-3">
        @forelse($barbers as $index => $barber)
            <div class="col-sm-6 col-lg-4">
                <article class="barber-card">
                    <div class="barber-avatar-wrap"><span class="barber-avatar">{{ mb_strtoupper(mb_substr($barber->name, 0, 1)) }}</span><span class="barber-availability"></span></div>
                    <div class="barber-profile"><span class="barber-number">BARBER / {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $barber->name }}</h3><span class="barber-caption">De Barba Studio · Grooming Specialist</span></div>
                    <i class="bi bi-arrow-up-right barber-arrow"></i>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="surface-soft p-4 muted small">Informasi barber akan ditampilkan setelah data tersedia.</div></div>
        @endforelse
    </div>
</section>

<section class="appointment-banner">
    <div><span class="eyebrow">MAKE ROOM FOR YOURSELF</span><h2>Good style is never<br>an accident<span class="title-period">.</span></h2><p>Luangkan waktu untuk tampil lebih percaya diri. Pilih layanan dan jadwal yang paling nyaman.</p></div>
    @auth
        <a class="btn btn-brand btn-lg" href="{{ route('bookings.create') }}">Atur Kunjungan <i class="bi bi-arrow-up-right ms-2"></i></a>
    @else
        <a class="btn btn-brand btn-lg" href="{{ route('register') }}">Buat Reservasi <i class="bi bi-arrow-up-right ms-2"></i></a>
    @endauth
</section>
@endsection
