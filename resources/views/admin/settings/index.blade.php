@extends('layouts.admin')
@section('title', 'Pengaturan Usaha')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Operasional</span><h1 class="page-title">Pengaturan usaha.</h1><p class="page-subtitle">Atur jam buka, hari tutup mingguan, dan tanggal libur khusus De Barba.</p></div>
</div>

<section class="surface surface-pad mb-4">
    <h2 class="section-title">Jam operasional</h2>
    <p class="section-note mb-3">Perubahan tidak akan disimpan jika membuat booking aktif yang sudah ada menjadi tidak valid.</p>
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-md-4"><label class="form-label" for="open-time">Jam buka</label><input class="form-control" id="open-time" type="time" name="open_time" value="{{ old('open_time', $settings->openingTime()) }}" required></div>
            <div class="col-12 col-md-4"><label class="form-label" for="close-time">Jam tutup</label><input class="form-control" id="close-time" type="time" name="close_time" value="{{ old('close_time', $settings->closingTime()) }}" required></div>
            <div class="col-12">
                <label class="form-label d-block">Hari tutup rutin</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($days as $day => $dayName)
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="closed_days[]" id="closed-{{ $day }}" value="{{ $day }}" @checked(in_array($day, old('closed_days', $settings->closed_days ?? [])))><label class="form-check-label" for="closed-{{ $day }}">{{ $dayName }}</label></div>
                    @endforeach
                </div>
            </div>
            <div class="col-12"><button class="btn btn-brand" type="submit"><i class="bi bi-check2 me-2"></i>Simpan pengaturan</button></div>
        </div>
    </form>
</section>

<section class="surface surface-pad mb-4">
    <h2 class="section-title">Tambahkan tanggal libur khusus</h2>
    <p class="section-note mb-3">Tanggal yang masih memiliki booking aktif harus dikosongkan terlebih dahulu sebelum dijadikan hari libur.</p>
    <form method="POST" action="{{ route('admin.settings.closures.store') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-12 col-md-4"><label class="form-label" for="closed-date">Tanggal libur</label><input class="form-control" id="closed-date" type="date" name="closed_date" min="{{ today()->format('Y-m-d') }}" required></div>
        <div class="col-12 col-md-6"><label class="form-label" for="closure-reason">Keterangan</label><input class="form-control" id="closure-reason" name="reason" maxlength="160" placeholder="Contoh: Libur hari raya"></div>
        <div class="col-12 col-md-2 d-grid"><button class="btn btn-brand" type="submit">Tambah tanggal</button></div>
    </form>
</section>

<section class="surface surface-pad">
    <h2 class="section-title">Tanggal libur khusus mendatang</h2>
    @if($closures->count())
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($closures as $closure)
                <tr>
                    <td class="fw-semibold">{{ $closure->closed_date->format('d/m/Y') }}</td>
                    <td>{{ $closure->reason ?: '—' }}</td>
                    <td><form method="POST" action="{{ route('admin.settings.closures.destroy', $closure) }}" onsubmit="return confirm('Hapus tanggal libur ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger-soft" type="submit">Hapus</button></form></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        {{ $closures->links() }}
    @else
        <div class="empty-state py-4"><p class="mb-0">Belum ada tanggal libur khusus.</p></div>
    @endif
</section>
@endsection
