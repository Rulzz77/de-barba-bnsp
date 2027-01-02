<div class="sidebar-modern">
    <a href="{{ route('admin.dashboard') }}" class="brand-section" aria-label="De Barba Admin, buka dashboard">
        <span class="logo-wrapper"><span class="brand-mark"><span>DB</span></span></span>
        <span class="brand-text"><strong>DE BARBA<span> BARBER</span></strong><small>RUANG ADMIN</small></span>
    </a>

    <div class="menu-divider">RINGKASAN</div>
    <ul class="nav-list">
        <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a></li>
    </ul>

    <div class="menu-divider">OPERASIONAL</div>
    <ul class="nav-list">
        <li><a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"><i class="bi bi-calendar2-check"></i><span>Kelola booking</span></a></li>
        <li><a href="{{ route('admin.shifts.index') }}" class="nav-link {{ request()->routeIs('admin.shifts.*', 'admin.time-offs.*') ? 'active' : '' }}"><i class="bi bi-calendar-week"></i><span>Jadwal barber</span></a></li>
        <li><a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-sliders"></i><span>Pengaturan usaha</span></a></li>
    </ul>

    <div class="menu-divider">DATA MASTER</div>
    <ul class="nav-list">
        <li><a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="bi bi-scissors"></i><span>Daftar layanan</span></a></li>
        <li><a href="{{ route('admin.barbers.index') }}" class="nav-link {{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i><span>Data barber</span></a></li>
        <li><a href="{{ route('admin.galleries.index') }}" class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}"><i class="bi bi-images"></i><span>Galeri</span></a></li>
    </ul>

    <div class="menu-divider">ANALISIS</div>
    <ul class="nav-list">
        <li><a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow"></i><span>Laporan pendapatan</span></a></li>
    </ul>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}"><i class="bi bi-arrow-left"></i><span>Kembali ke situs</span></a>
        <div class="sidebar-note">Kelola reservasi, jadwal, layanan, barber, galeri, dan laporan De Barba dari satu tempat.</div>
    </div>
</div>
