<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'De Barba') · De Barba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--gold:#ffb400;--ink:#111315;--panel:#1b1e21;--muted:#a9adb2;--line:#30353a}
        body{font-family:Poppins,sans-serif;background:var(--ink);color:#f7f7f7;min-height:100vh}
        .navbar{background:#17191c;border-bottom:1px solid var(--line)}
        .navbar-brand,.brand{font-weight:700;letter-spacing:.08em;color:var(--gold)!important}
        .nav-link{color:#d8dadd!important}.nav-link:hover{color:var(--gold)!important}
        .container-main{max-width:1180px}.panel{background:var(--panel);border:1px solid var(--line);border-radius:16px}
        .muted{color:var(--muted)}.text-gold{color:var(--gold)!important}
        .btn-gold{background:var(--gold);border-color:var(--gold);color:#171717;font-weight:600}.btn-gold:hover{background:#e5a200;border-color:#e5a200;color:#111}
        .btn-outline-gold{border-color:var(--gold);color:var(--gold)}.btn-outline-gold:hover{background:var(--gold);color:#111}
        .form-control,.form-select{background:#121416;border-color:#3a4046;color:#fff}.form-control:focus,.form-select:focus{background:#121416;color:#fff;border-color:var(--gold);box-shadow:0 0 0 .2rem #ffb40022}
        .form-control::placeholder{color:#7d858d}.table{--bs-table-bg:transparent;--bs-table-color:#eee;--bs-table-border-color:var(--line);vertical-align:middle}
        .table thead th{color:var(--gold);font-weight:600}.badge-soft{background:#ffb40020;color:var(--gold);border:1px solid #ffb40055}
        a{color:var(--gold);text-decoration:none}a:hover{color:#ffd36b}.alert{border-radius:12px}
        .metric{font-size:1.8rem;font-weight:700}.hero{padding:5rem 0 4rem;background:radial-gradient(ellipse at top right,#ffb40017,transparent 48%)}
        .pagination .page-link{background:#191c1f;border-color:var(--line);color:var(--gold)}.pagination .active>.page-link{background:var(--gold);border-color:var(--gold);color:#111}
        footer{border-top:1px solid var(--line);color:var(--muted)}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container container-main">
        <a class="navbar-brand" href="{{ route('home') }}">DE BARBA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                @auth
                    <a class="nav-link" href="{{ route('bookings.index') }}">Booking Saya</a>
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="ms-lg-2">@csrf<button class="btn btn-sm btn-outline-gold">Keluar</button></form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-sm btn-gold ms-lg-2" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
<main class="container container-main py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="mt-5 py-4"><div class="container container-main d-flex justify-content-between flex-wrap gap-2"><span>© {{ date('Y') }} De Barba</span><span class="small">Sistem Informasi Booking Barbershop · Proyek Asesmen</span></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
