<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0e0f">
    <meta name="description" content="De Barba — sistem informasi booking barbershop.">
    <title>@yield('title', 'De Barba') · De Barba</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/de-barba-bnsp.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
    <div class="container navbar-inner" style="max-width:1240px">
        <a class="brand-lockup" href="{{ route('home') }}" aria-label="De Barba — Beranda">
            <span class="brand-mark">DB</span>
            <span><span class="brand-name">DE BARBA</span><span class="brand-caption">BARBERSHOP STUDIO</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav nav-main ms-auto align-items-lg-center">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                @auth
                    @if(!auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Booking Saya</a>
                        <a class="btn btn-sm btn-brand ms-lg-2" href="{{ route('bookings.create') }}"><i class="bi bi-plus-lg me-1"></i>Booking Baru</a>
                    @else
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                    @endif
                    <span class="nav-user ms-lg-3"><span class="nav-user-icon"><i class="bi bi-person"></i></span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="ms-lg-1">@csrf<button class="btn btn-sm btn-quiet" type="submit">Keluar</button></form>
                @else
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-sm btn-brand ms-lg-2" href="{{ route('register') }}">Buat Akun <i class="bi bi-arrow-up-right ms-1"></i></a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@auth
    @if(auth()->user()->isAdmin())
        <div class="admin-nav">
            <div class="container admin-nav-inner" style="max-width:1240px">
                <span class="admin-nav-label">ADMIN</span>
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i> Ringkasan</a>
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
        <span><span class="footer-brand">DE BARBA</span> <span class="mx-1">·</span> Sistem Informasi Booking Barbershop</span>
        <span>© {{ date('Y') }} De Barba. Dibuat untuk pengalaman reservasi yang lebih rapi.</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
