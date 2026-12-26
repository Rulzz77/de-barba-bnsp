@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center py-4"><div class="col-md-6 col-lg-5"><div class="panel p-4 p-md-5"><p class="text-gold small mb-1">SELAMAT DATANG</p><h1 class="h3 mb-4">Masuk ke De Barba</h1>
<form method="POST" action="{{ route('login.store') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Kata sandi</label><input class="form-control" type="password" name="password" required></div>
<div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label muted" for="remember">Ingat saya</label></div>
<button class="btn btn-gold w-100">Masuk</button></form><p class="muted small mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p></div></div></div>
@endsection
