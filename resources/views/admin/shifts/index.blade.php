@extends('layouts.admin')
@section('title', 'Jadwal Barber')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Operasional</span><h1 class="page-title">Jadwal barber.</h1><p class="page-subtitle">Atur jam kerja, istirahat, dan tanggal ketidakhadiran masing-masing barber.</p></div>
</div>

@forelse($barbers as $barber)
    <section class="surface surface-pad mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
            <div><h2 class="section-title mb-1">{{ $barber->name }}</h2><span class="section-note">Jam usaha {{ $settings->openingTime() }}–{{ $settings->closingTime() }}.</span></div>
            <span class="status-pill {{ $barber->is_active ? 'status-success' : 'status-muted' }}">{{ $barber->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Hari</th><th>Jam mulai</th><th>Jam selesai</th><th>Istirahat</th><th>Libur</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($days as $day => $dayName)
                    @php($schedule = $barber->schedules->firstWhere('day_of_week', $day))
                    <tr>
                        <td class="fw-semibold">
                            <form id="shift-{{ $barber->id }}-{{ $day }}" method="POST" action="{{ route('admin.shifts.schedule.update', $barber) }}">@csrf @method('PUT')
                                <input type="hidden" name="day_of_week" value="{{ $day }}">
                                <input type="hidden" name="is_day_off" value="0">
                            </form>
                            {{ $dayName }}
                        </td>
                        <td><input form="shift-{{ $barber->id }}-{{ $day }}" class="form-control form-control-sm" style="min-width:115px" type="time" name="start_time" value="{{ $schedule?->start_time ? substr($schedule->start_time, 0, 5) : $settings->openingTime() }}"></td>
                        <td><input form="shift-{{ $barber->id }}-{{ $day }}" class="form-control form-control-sm" style="min-width:115px" type="time" name="end_time" value="{{ $schedule?->end_time ? substr($schedule->end_time, 0, 5) : $settings->closingTime() }}"></td>
                        <td><div class="d-flex gap-1"><input form="shift-{{ $barber->id }}-{{ $day }}" class="form-control form-control-sm" style="min-width:105px" aria-label="Mulai istirahat {{ $dayName }}" type="time" name="break_start" value="{{ $schedule?->break_start ? substr($schedule->break_start, 0, 5) : '' }}"><input form="shift-{{ $barber->id }}-{{ $day }}" class="form-control form-control-sm" style="min-width:105px" aria-label="Selesai istirahat {{ $dayName }}" type="time" name="break_end" value="{{ $schedule?->break_end ? substr($schedule->break_end, 0, 5) : '' }}"></div></td>
                        <td><div class="form-check"><input form="shift-{{ $barber->id }}-{{ $day }}" class="form-check-input" type="checkbox" name="is_day_off" id="off-{{ $barber->id }}-{{ $day }}" value="1" @checked($schedule?->is_day_off)><label class="form-check-label small" for="off-{{ $barber->id }}-{{ $day }}">Libur</label></div></td>
                        <td><button form="shift-{{ $barber->id }}-{{ $day }}" class="btn btn-sm btn-brand" type="submit">Simpan</button></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <p class="form-hint mb-0">Hari tanpa jadwal khusus mengikuti jam usaha. Simpan sebagai libur untuk menutup hari kerja barber ini.</p>
    </section>
@empty
    <div class="surface surface-pad empty-state"><div class="empty-icon"><i class="bi bi-person-plus"></i></div><h3>Belum ada barber</h3><p>Tambahkan data barber sebelum mengatur jadwal kerjanya.</p><a class="btn btn-brand" href="{{ route('admin.barbers.create') }}">Tambah barber</a></div>
@endforelse

<section class="surface surface-pad mb-4">
    <h2 class="section-title">Tambah cuti atau ketidakhadiran</h2>
    <p class="section-note mb-3">Kosongkan kedua jam untuk cuti sehari penuh. Isi kedua jam untuk ketidakhadiran sebagian hari.</p>
    <form method="POST" action="{{ route('admin.time-offs.store') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-12 col-md-3"><label class="form-label" for="timeoff-barber">Barber</label><select class="form-select" id="timeoff-barber" name="barber_id" required><option value="">Pilih barber</option>@foreach($barbers as $barber)<option value="{{ $barber->id }}">{{ $barber->name }}</option>@endforeach</select></div>
        <div class="col-12 col-md-2"><label class="form-label" for="off-date">Tanggal</label><input class="form-control" id="off-date" type="date" name="off_date" min="{{ today()->format('Y-m-d') }}" required></div>
        <div class="col-6 col-md-2"><label class="form-label" for="off-start">Mulai (opsional)</label><input class="form-control" id="off-start" type="time" name="start_time"></div>
        <div class="col-6 col-md-2"><label class="form-label" for="off-end">Selesai (opsional)</label><input class="form-control" id="off-end" type="time" name="end_time"></div>
        <div class="col-12 col-md-2"><label class="form-label" for="off-reason">Keterangan</label><input class="form-control" id="off-reason" name="reason" maxlength="160" placeholder="Cuti, izin, dll."></div>
        <div class="col-12 col-md-1 d-grid"><button class="btn btn-brand" type="submit">Tambah</button></div>
    </form>
</section>

<section class="surface surface-pad">
    <h2 class="section-title">Daftar ketidakhadiran mendatang</h2>
    @if($timeOffs->count())
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Barber</th><th>Tanggal</th><th>Waktu</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($timeOffs as $timeOff)
                <tr>
                    <td class="fw-semibold">{{ $timeOff->barber->name }}</td>
                    <td>{{ $timeOff->off_date->format('d/m/Y') }}</td>
                    <td>{{ $timeOff->start_time ? substr($timeOff->start_time, 0, 5).'–'.substr($timeOff->end_time, 0, 5) : 'Sehari penuh' }}</td>
                    <td>{{ $timeOff->reason ?: '—' }}</td>
                    <td><form method="POST" action="{{ route('admin.time-offs.destroy', $timeOff) }}" onsubmit="return confirm('Hapus jadwal ketidakhadiran ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger-soft" type="submit">Hapus</button></form></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        {{ $timeOffs->links() }}
    @else
        <div class="empty-state py-4"><p class="mb-0">Belum ada jadwal cuti atau ketidakhadiran.</p></div>
    @endif
</section>
@endsection
