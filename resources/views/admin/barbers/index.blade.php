@extends('layouts.admin')
@section('title', 'Kelola Barber')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Data master</span><h1 class="page-title">Tim barber.</h1><p class="page-subtitle">Kelola nama dan status barber yang dapat dipilih pelanggan saat membuat reservasi.</p></div>
    <a class="btn btn-brand btn-lg" href="{{ route('admin.barbers.create') }}"><i class="bi bi-plus-lg me-2"></i>Tambah Barber</a>
</div>
<div class="surface surface-pad">
    <div class="section-heading"><div><h2 class="section-title">Daftar barber</h2><span class="section-note">Data tim yang terdaftar di sistem.</span></div></div>
    @if($barbers->count())
        <div class="table-shell"><div class="table-responsive"><table class="table">
            <thead><tr><th>Nama barber</th><th>Nomor telepon</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach($barbers as $barber)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><span class="barber-avatar" style="width:36px;height:36px;flex-basis:36px">{{ mb_strtoupper(mb_substr($barber->name, 0, 1)) }}</span><span class="cell-primary">{{ $barber->name }}</span></div></td>
                    <td>{{ $barber->phone ?: '—' }}</td>
                    <td><span class="status-pill {{ $barber->is_active ? 'status-success' : 'status-muted' }}">{{ $barber->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td><div class="d-flex justify-content-end gap-2"><a class="btn btn-sm btn-quiet" href="{{ route('admin.barbers.edit', $barber) }}"><i class="bi bi-pencil me-1"></i>Ubah</a><form method="POST" action="{{ route('admin.barbers.destroy', $barber) }}" onsubmit="return confirm('Hapus barber ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger-soft" type="submit"><i class="bi bi-trash me-1"></i>Hapus</button></form></div></td>
                </tr>
            @endforeach
            </tbody>
        </table></div></div>
        {{ $barbers->links() }}
    @else
        <div class="empty-state"><div class="empty-icon"><i class="bi bi-person-plus"></i></div><h3>Belum ada barber</h3><p>Tambahkan barber agar pelanggan dapat memilih tim saat melakukan reservasi.</p><a href="{{ route('admin.barbers.create') }}" class="btn btn-brand">Tambah Barber</a></div>
    @endif
</div>
@endsection
