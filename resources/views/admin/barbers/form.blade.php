@extends('layouts.admin')
@section('title', $formTitle)
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Data master · Barber</span><h1 class="page-title">{{ $formTitle }}.</h1><p class="page-subtitle">Lengkapi informasi barber yang akan ditampilkan dalam pilihan reservasi.</p></div>
    <a class="btn btn-quiet" href="{{ route('admin.barbers.index') }}"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>
<div class="row g-4">
    <div class="col-lg-8"><div class="surface surface-pad">
        <form method="POST" action="{{ $barber->exists ? route('admin.barbers.update', $barber) : route('admin.barbers.store') }}">@csrf @if($barber->exists)@method('PUT')@endif
            <div class="mb-3"><label class="form-label" for="name">Nama barber</label><input class="form-control" id="name" name="name" value="{{ old('name', $barber->name) }}" placeholder="Masukkan nama barber" required></div>
            <div class="mb-4"><label class="form-label" for="phone">Nomor telepon <span class="muted fw-normal">(opsional)</span></label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $barber->phone) }}" placeholder="08xxxxxxxxxx"></div>
            <div class="surface-soft p-3 mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $barber->exists ? $barber->is_active : true))><label class="form-check-label fw-bold small" for="is_active">Barber aktif</label></div><span class="form-hint ms-4">Barber nonaktif tidak tersedia untuk booking baru.</span></div>
            <button class="btn btn-brand btn-lg" type="submit"><i class="bi bi-check2 me-2"></i>Simpan Data</button>
        </form>
    </div></div>
    <div class="col-lg-4"><div class="helper-panel"><i class="bi bi-info-circle"></i><strong class="d-block text-light mb-1">Catatan pengelolaan</strong>Pastikan nama barber mudah dikenali pelanggan. Perubahan status aktif hanya memengaruhi pilihan untuk reservasi berikutnya.</div></div>
</div>
@endsection
