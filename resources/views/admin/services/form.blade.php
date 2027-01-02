@extends('layouts.admin')
@section('title', $formTitle)
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Data master · Layanan</span><h1 class="page-title">{{ $formTitle }}.</h1><p class="page-subtitle">Informasi ini digunakan untuk menampilkan katalog dan menghitung booking pelanggan.</p></div>
    <a class="btn btn-quiet" href="{{ route('admin.services.index') }}"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>
<div class="row g-4">
    <div class="col-lg-8"><div class="surface surface-pad">
        <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">@csrf @if($service->exists)@method('PUT')@endif
            <div class="mb-3"><label class="form-label" for="name">Nama layanan</label><input class="form-control" id="name" name="name" value="{{ old('name', $service->name) }}" placeholder="Contoh: Classic Haircut" required></div>
            <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="3" maxlength="500" placeholder="Jelaskan layanan secara singkat.">{{ old('description', $service->description) }}</textarea></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label" for="price">Harga (Rp)</label><input class="form-control" id="price" type="number" min="0" name="price" value="{{ old('price', $service->price) }}" placeholder="35000" required></div>
                <div class="col-md-6 mb-3"><label class="form-label" for="duration_minutes">Durasi (menit)</label><input class="form-control" id="duration_minutes" type="number" min="5" max="360" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" placeholder="30" required></div>
            </div>
            <div class="surface-soft p-3 mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $service->exists ? $service->is_active : true))><label class="form-check-label fw-bold small" for="is_active">Layanan aktif</label></div><span class="form-hint ms-4">Layanan nonaktif tidak dapat dipilih pada booking baru.</span></div>
            <button class="btn btn-brand btn-lg" type="submit"><i class="bi bi-check2 me-2"></i>Simpan Layanan</button>
        </form>
    </div></div>
    <div class="col-lg-4"><div class="helper-panel"><i class="bi bi-lightbulb"></i><strong class="d-block text-light mb-1">Tips pengisian</strong>Gunakan nama yang singkat dan jelas. Durasi akan dijumlahkan dengan layanan lain yang dipilih pelanggan untuk memeriksa ketersediaan slot.</div></div>
</div>
@endsection
