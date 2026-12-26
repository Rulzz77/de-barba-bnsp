@extends('layouts.app')
@section('title', $formTitle)
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="panel p-4"><h1 class="h4 mb-4">{{ $formTitle }}</h1><form method="POST" action="{{ $barber->exists ? route('admin.barbers.update',$barber) : route('admin.barbers.store') }}">@csrf @if($barber->exists)@method('PUT')@endif
<div class="mb-3"><label class="form-label">Nama barber</label><input class="form-control" name="name" value="{{ old('name',$barber->name) }}" required></div><div class="mb-3"><label class="form-label">Nomor telepon</label><input class="form-control" name="phone" value="{{ old('phone',$barber->phone) }}"></div>
<div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active',$barber->exists ? $barber->is_active : true))><label class="form-check-label" for="is_active">Barber aktif</label></div><button class="btn btn-gold">Simpan</button> <a class="btn btn-outline-gold" href="{{ route('admin.barbers.index') }}">Kembali</a></form></div></div></div>
@endsection
