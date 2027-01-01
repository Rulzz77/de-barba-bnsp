<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0b0a">
    <meta name="description" content="De Barba Studio — reservasi grooming premium dengan jadwal yang tertata.">
    <title>@yield('title', 'De Barba Studio') · De Barba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/de-barba-bnsp.css') }}" rel="stylesheet">
</head>
<body>
<div class="studio-topline">
    <div class="studio-topline-inner">
        <span><i class="bi bi-stars"></i> DE BARBA STUDIO <span class="topline-divider">/</span> THE ART OF A GOOD CUT</span>
        <span class="topline-hours"><i class="bi bi-clock"></i> OPEN DAILY · 09.00–21.00 WIB</span>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
    <div class="container navbar-inner">
        <a class="brand-lockup" href="{{ route('home') }}" aria-label="De Barba — Beranda">
            <span class="brand-mark"><span>DB</span></span>
            <span class="brand-wording"><span class="brand-name">DE BARBA</span><span class="brand-caption">GROOMING & BARBER STUDIO</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav nav-main ms-auto align-items-lg-center">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                @auth
                    @if(!auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Reservasi Saya</a>
                        <a class="btn btn-sm btn-brand ms-lg-3" href="{{ route('bookings.create') }}">Buat Reservasi <i class="bi bi-arrow-up-right ms-1"></i></a>
                    @else
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                    @endif
                    <span class="nav-user ms-lg-3"><span class="nav-user-icon"><i class="bi bi-person"></i></span><span>{{ auth()->user()->name }}</span></span>
                    <form method="POST" action="{{ route('logout') }}" class="ms-lg-1">@csrf<button class="btn btn-sm btn-quiet" type="submit">Keluar</button></form>
                @else
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-sm btn-brand ms-lg-3" href="{{ route('register') }}">Mulai Reservasi <i class="bi bi-arrow-up-right ms-1"></i></a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@auth
    @if(auth()->user()->isAdmin())
        <div class="admin-nav">
            <div class="container admin-nav-inner">
                <span class="admin-nav-label"><i class="bi bi-grid-1x2-fill me-1"></i> STUDIO CONTROL</span>
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-columns-gap"></i> Ringkasan</a>
                <a class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}"><i class="bi bi-calendar2-check"></i> Booking</a>
                <a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}"><i class="bi bi-scissors"></i> Layanan</a>
                <a class="{{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}" href="{{ route('admin.barbers.index') }}"><i class="bi bi-person-badge"></i> Barber</a>
                <a class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}"><i class="bi bi-graph-up-arrow"></i> Laporan</a>
            </div>
        </div>
    @endif
@endauth

<main class="app-main">
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="status"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert"><i class="bi bi-exclamation-circle-fill"></i><span>{{ session('error') }}</span></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <div class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali data yang dimasukkan.</div>
            <ul class="mb-0 ps-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>

<footer class="app-footer">
    <div class="footer-inner">
        <div class="footer-main">
            <a class="brand-lockup footer-lockup" href="{{ route('home') }}">
                <span class="brand-mark"><span>DB</span></span>
                <span class="brand-wording"><span class="brand-name">DE BARBA</span><span class="brand-caption">GROOMING & BARBER STUDIO</span></span>
            </a>
            <p>Ritual grooming yang lebih personal. Potongan presisi, layanan penuh perhatian, dan reservasi yang tertata.</p>
        </div>
        <div class="footer-details">
            <span class="footer-kicker">VISIT THE STUDIO</span>
            <span>Setiap hari · 09.00–21.00 WIB</span>
            <span>Reservasi online · De Barba Studio</span>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} DE BARBA STUDIO. ALL RIGHTS RESERVED.</span>
            <span>CRAFTED WITH CARE <i class="bi bi-heart-fill"></i></span>
        </div>
    </div>
    <div class="footer-credit">Foto interior oleh <a href="https://unsplash.com/photos/barber-chairs-in-modern-salon-k79pEH5HB84" target="_blank" rel="noopener noreferrer">Xalo Mustafa / Unsplash</a>.</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
