<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FAF3E8">
    <meta name="description" content="De Barba Barbershop — pilih layanan, barber, dan jadwal reservasi.">
    <title>@yield('title', 'De Barba Barbershop')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/de-barba-bnsp.css') }}" rel="stylesheet">
    <link href="{{ asset('css/de-barba-classic.css') }}?v=20270102-operations-r5" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php($shopSettings = \App\Models\BarbershopSetting::current())
<nav class="navbar navbar-expand-lg app-navbar" aria-label="Navigasi utama">
    <div class="container navbar-inner">
        <a class="brand-lockup" href="{{ route('home') }}" aria-label="De Barba — Beranda">
            <span class="brand-mark">DB</span>
            <span class="brand-wording"><span class="brand-name">DE BARBA</span><span class="brand-caption">BARBERSHOP</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav nav-main ms-auto align-items-lg-center">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}" href="{{ route('gallery.index') }}">Galeri</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard admin</a>
                    @else
                        <a class="nav-link {{ request()->routeIs('bookings.index') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Reservasi saya</a>
                        <a class="btn btn-sm btn-brand ms-lg-2" href="{{ route('bookings.create') }}">Buat reservasi</a>
                    @endif
                    <span class="nav-user ms-lg-3">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="ms-lg-2">@csrf
                        <button class="btn btn-sm btn-quiet" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-sm btn-brand ms-lg-2" href="{{ route('register') }}">Buat reservasi</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="app-main">
    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2 ps-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>

<footer class="app-footer">
    <div class="footer-inner">
        <div class="footer-main">
            <a class="brand-lockup footer-lockup" href="{{ route('home') }}">
                <span class="brand-mark">DB</span>
                <span class="brand-wording"><span class="brand-name">DE BARBA</span><span class="brand-caption">BARBERSHOP</span></span>
            </a>
            <p>Reservasi layanan barbershop dengan jadwal yang lebih mudah diatur.</p>
        </div>
        <div class="footer-details">
            <strong>Jam layanan</strong>
            <span>{{ str_replace(':', '.', $shopSettings->openingTime()) }}–{{ str_replace(':', '.', $shopSettings->closingTime()) }} WIB</span>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} De Barba Barbershop.</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
