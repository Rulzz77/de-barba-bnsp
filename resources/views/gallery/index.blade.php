@extends('layouts.app')
@section('title', 'Galeri · De Barba')
@section('content')
<div class="page-heading">
    <div>
        <h1 class="page-title">Galeri</h1>
        <p class="page-subtitle">Foto hasil potongan dan suasana De Barba.</p>
    </div>
</div>

@if($galleries->count())
    <div class="gallery-grid">
        @foreach($galleries as $gallery)
            <button
                class="gallery-card"
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#galleryImageModal"
                data-image="{{ Storage::disk('public')->url($gallery->image_path) }}"
                data-title="{{ $gallery->title ?: 'Galeri De Barba' }}"
                aria-label="Lihat {{ $gallery->title ?: 'foto galeri De Barba' }}"
            >
                <img
                    src="{{ Storage::disk('public')->url($gallery->image_path) }}"
                    alt="{{ $gallery->title ?: 'Foto galeri De Barba' }}"
                    loading="lazy"
                >
                <span>{{ $gallery->title ?: 'De Barba' }}</span>
            </button>
        @endforeach
    </div>
    <div class="mt-4">{{ $galleries->links() }}</div>

    <div class="modal fade gallery-modal" id="galleryImageModal" tabindex="-1" aria-labelledby="galleryImageTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-6" id="galleryImageTitle">Galeri De Barba</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-2">
                    <img class="gallery-modal-image" id="galleryModalImage" src="" alt="">
                </div>
            </div>
        </div>
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon mb-2"><i class="bi bi-images fs-2"></i></div>
        <h2 class="h5">Galeri belum diisi</h2>
        <p class="mb-0">Foto yang ditambahkan admin akan muncul di halaman ini.</p>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('galleryImageModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        const image = modal.querySelector('#galleryModalImage');
        const title = modal.querySelector('#galleryImageTitle');

        image.src = trigger.dataset.image;
        image.alt = trigger.dataset.title;
        title.textContent = trigger.dataset.title;
    });

    modal.addEventListener('hidden.bs.modal', () => {
        modal.querySelector('#galleryModalImage').src = '';
    });
});
</script>
@endpush
