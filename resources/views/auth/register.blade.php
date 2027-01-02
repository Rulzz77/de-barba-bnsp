@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center">
    <div class="col-xl-9 col-lg-10">
        <div class="auth-grid">
            <aside class="auth-aside">
                <a class="brand-lockup" href="{{ route('home') }}">
                    <span class="brand-mark">DB</span>
                    <span><span class="brand-name">DE BARBA</span><span class="brand-caption">BARBERSHOP</span></span>
                </a>
                <h1 class="auth-aside-title">Buat akun pelanggan.</h1>
                <p class="auth-aside-copy mb-0">Dengan akun ini, kamu bisa membuat reservasi dan melihat riwayat kunjungan.</p>
            </aside>
            <section class="auth-panel">
                <div class="auth-panel-inner">
                    <h1 class="page-title mb-2">Daftar</h1>
                    <p class="page-subtitle mb-4">Lengkapi data berikut untuk membuat akun.</p>
                    <form method="POST" action="{{ route('register.store') }}">@csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nama lengkap</label>
                            <input class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" autocomplete="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="phone">Nomor telepon</label>
                            <input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" autocomplete="tel" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="password">Kata sandi</label>
                                <input class="form-control" id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                                <span class="form-hint">Minimal 8 karakter.</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="password_confirmation">Ulangi kata sandi</label>
                                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                            </div>
                        </div>
                        <button class="btn btn-brand w-100 mt-2" type="submit">Buat akun</button>
                    </form>
                    <div class="auth-footnote">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection