@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center py-3"><div class="col-md-7 col-lg-6"><div class="panel p-4 p-md-5"><p class="text-gold small mb-1">PELANGGAN BARU</p><h1 class="h3 mb-4">Buat akun</h1>
<form method="POST" action="{{ route('register.store') }}">@csrf
<div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Nomor telepon</label><input class="form-control" name="phone" value="{{ old('phone') }}" required></div>
<div class="mb-3"><label class="form-label">Kata sandi</label><input class="form-control" type="password" name="password" required minlength="8"></div>
<div class="mb-4"><label class="form-label">Ulangi kata sandi</label><input class="form-control" type="password" name="password_confirmation" required minlength="8"></div>
<button class="btn btn-gold w-100">Daftar</button></form><p class="muted small mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p></div></div></div>
@endsection
