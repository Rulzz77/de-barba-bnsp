@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center">
    <div class="col-xl-9 col-lg-10">
        <div class="auth-grid">
            <aside class="auth-aside">
                <a class="brand-lockup" href="{{ route('home') }}">
                    <span class="brand-mark">DB</span>
                    <span><span class="brand-name">DE BARBA</span><span class="brand-caption">BARBERSHOP</span></span>
                </a>
                <h1 class="auth-aside-title">Masuk ke akunmu.</h1>
                <p class="auth-aside-copy mb-0">Kelola reservasi dan lihat jadwal kunjunganmu di sini.</p>
            </aside>
            <section class="auth-panel">
                <div class="auth-panel-inner w-100">
                    <h1 class="page-title mb-2">Masuk</h1>
                    <p class="page-subtitle mb-4">Masukkan email dan kata sandi akunmu.</p>
                    <form method="POST" action="{{ route('login.store') }}">@csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Kata sandi</label>
                            <input class="form-control" id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                            <label class="form-check-label muted small" for="remember">Ingat saya di perangkat ini</label>
                        </div>
                        <button class="btn btn-brand w-100" type="submit">Masuk</button>
                    </form>
                    <div class="auth-footnote">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelanggan</a></div>
                    <div class="mt-4"><a href="{{ route('home') }}" class="small muted">Kembali ke beranda</a></div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection