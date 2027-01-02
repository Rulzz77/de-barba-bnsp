<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FAF3E8">
    <title>@yield('title', 'Panel Admin') · De Barba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/de-barba-bnsp.css') }}" rel="stylesheet">
    <link href="{{ asset('css/de-barba-classic.css') }}?v=20270102-operations-r5" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">
<div class="main-wrapper">
    <aside class="sidebar-container" id="adminSidebar" aria-label="Navigasi administrator">
        @include('admin.sidebar')
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <section class="content-area">
        <header class="top-navbar">
            <div class="top-navbar-left">
                <button id="sidebarToggle" type="button" aria-label="Buka atau tutup navigasi" aria-controls="adminSidebar" aria-expanded="false">
                    <i class="bi bi-list fs-5" aria-hidden="true"></i>
                </button>
                <div class="breadcrumb-text">DE BARBA <span class="mx-1">/</span><strong>{{ [
                    'dashboard' => 'Dashboard',
                    'bookings' => 'Kelola Booking',
                    'services' => 'Daftar Layanan',
                    'barbers' => 'Data Barber',
                    'galleries' => 'Galeri',
                    'reports' => 'Laporan Pendapatan',
                    'shifts' => 'Jadwal Barber',
                    'time-offs' => 'Jadwal Barber',
                    'settings' => 'Pengaturan Usaha'
                ][request()->segment(2) ?? 'dashboard'] ?? ucfirst(request()->segment(2) ?? 'Dashboard') }}</strong></div>
            </div>
            <div class="top-navbar-right">
                <a class="admin-site-link" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat situs</a>
                <div class="admin-user">
                    <span class="admin-avatar"><i class="bi bi-person-fill"></i></span>
                    <span class="admin-user-copy"><span class="admin-user-name">{{ auth()->user()->name }}</span><span class="admin-user-role">Administrator</span></span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf
                    <button type="submit" class="admin-logout" title="Keluar" aria-label="Keluar dari panel admin"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </header>

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="status"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert"><i class="bi bi-exclamation-circle-fill"></i><span>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger mb-4" role="alert"><strong class="d-block mb-2">Periksa kembali data yang dimasukkan.</strong><ul class="mb-0 ps-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
        <footer class="admin-footer">© {{ date('Y') }} DE BARBA · RUANG ADMINISTRATOR</footer>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const body = document.body;
    const button = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const sidebar = document.getElementById('adminSidebar');
    if (!button || !sidebar) return;

    const closeSidebar = () => {
        body.classList.remove('sidebar-open');
        button.setAttribute('aria-expanded', 'false');
        if (backdrop) backdrop.setAttribute('aria-hidden', 'true');
    };
    const openSidebar = () => {
        body.classList.add('sidebar-open');
        button.setAttribute('aria-expanded', 'true');
        if (backdrop) backdrop.setAttribute('aria-hidden', 'false');
    };
    button.addEventListener('click', () => body.classList.contains('sidebar-open') ? closeSidebar() : openSidebar());
    backdrop?.addEventListener('click', closeSidebar);
    sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
        if (window.innerWidth < 992) closeSidebar();
    }));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeSidebar();
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) closeSidebar();
    });
})();
</script>
@stack('scripts')
</body>
</html>
