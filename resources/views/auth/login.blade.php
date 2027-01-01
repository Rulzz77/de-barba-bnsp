@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center"><div class="col-xl-10">
    <div class="auth-grid">
        <aside class="auth-aside">
            <a class="brand-lockup" href="{{ route('home') }}"><span class="brand-mark">DB</span><span><span class="brand-name">DE BARBA</span><span class="brand-caption">BARBERSHOP STUDIO</span></span></a>
            <div><span class="eyebrow">Welcome back</span><h1 class="auth-aside-title">Good style starts with <span>good details.</span></h1></div>
            <p class="auth-aside-copy mb-0">Masuk untuk mengatur reservasi, memeriksa jadwal, dan melanjutkan pengalaman grooming-mu.</p>
        </aside>
        <section class="auth-panel d-flex align-items-center">
            <div class="auth-panel-inner w-100">
                <span class="eyebrow">Akses akun</span>
                <h1 class="page-title mt-2 mb-2">Selamat datang kembali.</h1>
                <p class="page-subtitle mb-4">Masukkan email dan kata sandi untuk melanjutkan.</p>
                <form method="POST" action="{{ route('login.store') }}">@csrf
                    <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus></div>
                    <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input class="form-control" id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required></div>
                    <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label muted small" for="remember">Ingat saya di perangkat ini</label></div>
                    <button class="btn btn-brand btn-lg w-100" type="submit">Masuk ke akun <i class="bi bi-arrow-right ms-2"></i></button>
                </form>
                <div class="auth-footnote">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelanggan</a></div>
                <div class="divider my-4"></div><a href="{{ route('home') }}" class="small muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda</a>
            </div>
        </section>
    </div>
</div></div>
@endsection
