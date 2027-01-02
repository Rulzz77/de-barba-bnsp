@extends('layouts.admin')
@section('title', 'Kelola Galeri')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Konten situs</span>
        <h1 class="page-title">Galeri.</h1>
        <p class="page-subtitle">Tambahkan foto hasil potongan atau suasana barbershop yang ingin ditampilkan ke pengunjung.</p>
    </div>
    <a class="btn btn-brand btn-lg" href="{{ route('admin.galleries.create') }}"><i class="bi bi-plus-lg me-2"></i>Tambah Foto</a>
</div>

<div class="surface surface-pad">
    @if($galleries->count())
        <div class="row g-3">
            @foreach($galleries as $gallery)
                <div class="col-sm-6 col-xl-4">
                    <article class="gallery-admin-card">
                        <img src="{{ Storage::disk('public')->url($gallery->image_path) }}" alt="{{ $gallery->title ?: 'Foto galeri De Barba' }}" loading="lazy">
                        <div class="gallery-admin-card-body">
                            <span class="gallery-admin-card-title">{{ $gallery->title ?: 'Tanpa judul' }}</span>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <a class="btn btn-sm btn-quiet" href="{{ route('admin.galleries.edit', $gallery) }}" aria-label="Ubah foto"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger-soft" type="submit" aria-label="Hapus foto"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $galleries->links() }}</div>
    @else
        <div class="empty-state">
            <div class="empty-icon mb-2"><i class="bi bi-images fs-2"></i></div>
            <h2 class="h5">Belum ada foto</h2>
            <p>Galeri masih kosong. Tambahkan foto milik De Barba saat sudah siap.</p>
            <a class="btn btn-brand" href="{{ route('admin.galleries.create') }}">Tambah Foto</a>
        </div>
    @endif
</div>
@endsection
