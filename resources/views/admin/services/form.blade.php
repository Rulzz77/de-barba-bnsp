@extends('layouts.app')
@section('title', $formTitle)
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="panel p-4"><h1 class="h4 mb-4">{{ $formTitle }}</h1><form method="POST" action="{{ $service->exists ? route('admin.services.update',$service) : route('admin.services.store') }}">@csrf @if($service->exists)@method('PUT')@endif
<div class="mb-3"><label class="form-label">Nama layanan</label><input class="form-control" name="name" value="{{ old('name',$service->name) }}" required></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="3">{{ old('description',$service->description) }}</textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Harga (Rp)</label><input class="form-control" type="number" min="0" name="price" value="{{ old('price',$service->price) }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Durasi (menit)</label><input class="form-control" type="number" min="5" max="360" name="duration_minutes" value="{{ old('duration_minutes',$service->duration_minutes) }}" required></div></div>
<div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active',$service->exists ? $service->is_active : true))><label class="form-check-label" for="is_active">Layanan aktif</label></div><button class="btn btn-gold">Simpan</button> <a class="btn btn-outline-gold" href="{{ route('admin.services.index') }}">Kembali</a></form></div></div></div>
@endsection
