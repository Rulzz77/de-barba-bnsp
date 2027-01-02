@extends('layouts.admin')
@section('title', $formTitle)
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Konten situs · Galeri</span>
        <h1 class="page-title">{{ $formTitle }}.</h1>
        <p class="page-subtitle">Unggah foto milik De Barba. Foto akan langsung tampil di halaman galeri publik.</p>
    </div>
    <a class="btn btn-quiet" href="{{ route('admin.galleries.index') }}"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="surface surface-pad">
            <form method="POST" action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" enctype="multipart/form-data">
                @csrf
                @if($gallery->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label" for="title">Judul foto (opsional)</label>
                    <input class="form-control" id="title" name="title" value="{{ old('title', $gallery->title) }}" maxlength="120" placeholder="Contoh: Low fade">
                </div>

                @if($gallery->exists)
                    <div class="mb-3">
                        <label class="form-label d-block">Foto saat ini</label>
                        <img class="gallery-preview" src="{{ Storage::disk('public')->url($gallery->image_path) }}" alt="{{ $gallery->title ?: 'Foto galeri saat ini' }}">
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label" for="image">{{ $gallery->exists ? 'Ganti foto (opsional)' : 'Pilih foto' }}</label>
                    <input class="form-control" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(!$gallery->exists)>
                    <span class="form-hint">Format JPG, PNG, atau WebP. Ukuran maksimal 4 MB.</span>
                </div>

                <button class="btn btn-brand btn-lg" type="submit"><i class="bi bi-check2 me-2"></i>Simpan Foto</button>
            </form>
        </div>
    </div>
</div>
@endsection
