@extends('layouts.admin')
@section('title', 'Kelola Layanan')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Data master</span><h1 class="page-title">Layanan.</h1><p class="page-subtitle">Atur katalog layanan, harga, dan estimasi durasi yang digunakan dalam kalkulasi booking.</p></div>
    <a class="btn btn-brand btn-lg" href="{{ route('admin.services.create') }}"><i class="bi bi-plus-lg me-2"></i>Tambah Layanan</a>
</div>
<div class="surface surface-pad">
    <div class="section-heading"><div><h2 class="section-title">Katalog layanan</h2><span class="section-note">Harga dan durasi menjadi acuan saat transaksi dibuat.</span></div></div>
    @if($services->count())
        <div class="table-shell"><div class="table-responsive"><table class="table">
            <thead><tr><th>Nama layanan</th><th>Harga</th><th>Durasi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach($services as $service)
                <tr>
                    <td><span class="cell-primary">{{ $service->name }}</span><span class="cell-secondary">{{ $service->description ?: 'Tanpa deskripsi' }}</span></td>
                    <td class="text-gold fw-bold">Rp{{ number_format($service->price, 0, ',', '.') }}</td>
                    <td>{{ $service->duration_minutes }} menit</td>
                    <td><span class="status-pill {{ $service->is_active ? 'status-success' : 'status-muted' }}">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td><div class="d-flex justify-content-end gap-2"><a class="btn btn-sm btn-quiet" href="{{ route('admin.services.edit', $service) }}"><i class="bi bi-pencil me-1"></i>Ubah</a><form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger-soft" type="submit"><i class="bi bi-trash me-1"></i>Hapus</button></form></div></td>
                </tr>
            @endforeach
            </tbody>
        </table></div></div>
        {{ $services->links() }}
    @else
        <div class="empty-state"><div class="empty-icon"><i class="bi bi-scissors"></i></div><h3>Katalog masih kosong</h3><p>Tambahkan layanan agar pelanggan dapat melihat harga dan durasi saat reservasi.</p><a href="{{ route('admin.services.create') }}" class="btn btn-brand">Tambah Layanan</a></div>
    @endif
</div>
@endsection
