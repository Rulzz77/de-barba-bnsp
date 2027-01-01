@extends('layouts.app')
@section('title', 'Buat Booking')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">Reservasi baru</span><h1 class="page-title">Atur kunjunganmu.</h1><p class="page-subtitle">Pilih layanan, barber, dan waktu. Kami akan memeriksa kembali ketersediaan jadwal sebelum booking disimpan.</p></div>
    <a class="btn btn-quiet" href="{{ route('bookings.index') }}"><i class="bi bi-clock-history me-2"></i>Riwayat Booking</a>
</div>

<form method="POST" action="{{ route('bookings.store') }}">
    @csrf
    <div class="booking-grid">
        <div class="surface surface-pad">
            <div class="mb-4">
                <div class="form-section-title"><span class="step-number">01</span>Pilih layanan</div>
                <p class="muted small mb-3">Kamu bisa memilih lebih dari satu layanan.</p>
                <div class="d-grid gap-2">
                    @forelse($services as $service)
                        <label class="booking-option" for="service-{{ $service->id }}">
                            <span><span class="booking-option-name d-block">{{ $service->name }}</span><span class="booking-option-meta">{{ $service->duration_minutes }} menit · {{ $service->description ?: 'Layanan De Barba' }}</span></span>
                            <span class="d-flex align-items-center gap-3"><span class="booking-option-price">Rp{{ number_format($service->price, 0, ',', '.') }}</span><input class="form-check-input" id="service-{{ $service->id }}" type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, old('service_ids', [])))></span>
                        </label>
                    @empty
                        <div class="helper-panel"><i class="bi bi-info-circle"></i>Belum ada layanan aktif. Silakan hubungi admin.</div>
                    @endforelse
                </div>
            </div>
            <div class="divider my-4"></div>
            <div class="mb-4">
                <div class="form-section-title"><span class="step-number">02</span>Pilih barber</div>
                <label class="form-label" for="barber_id">Barber pilihan</label>
                <select class="form-select" id="barber_id" name="barber_id" required>
                    <option value="">Pilih barber yang tersedia</option>
                    @foreach($barbers as $barber)
                        <option value="{{ $barber->id }}" @selected(old('barber_id') == $barber->id)>{{ $barber->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="divider my-4"></div>
            <div class="mb-4">
                <div class="form-section-title"><span class="step-number">03</span>Tentukan jadwal</div>
                <label class="form-label" for="schedule_at">Tanggal dan waktu kunjungan</label>
                <input class="form-control" id="schedule_at" type="datetime-local" name="schedule_at" value="{{ old('schedule_at') }}" min="{{ now()->addMinutes(30)->format('Y-m-d\TH:i') }}" required>
                <span class="form-hint"><i class="bi bi-clock me-1"></i>Jam operasional 09.00–21.00 WIB. Sistem memeriksa durasi dan bentrokan jadwal di server.</span>
            </div>
            <div class="mb-4">
                <label class="form-label" for="notes">Catatan tambahan <span class="muted fw-normal">(opsional)</span></label>
                <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="500" placeholder="Contoh: bagian samping dibuat lebih tipis.">{{ old('notes') }}</textarea>
            </div>
            <div class="d-flex flex-wrap gap-2"><button class="btn btn-brand btn-lg" type="submit">Konfirmasi Booking <i class="bi bi-arrow-right ms-2"></i></button><a class="btn btn-quiet btn-lg" href="{{ route('bookings.index') }}">Batal</a></div>
        </div>
        <aside class="booking-aside">
            <span class="booking-aside-mark"><i class="bi bi-calendar2-check"></i></span>
            <h2 class="h5 mt-3 mb-2 fw-bold">Sebelum mengirim</h2>
            <p class="muted small" style="line-height:1.75">Pastikan layanan, barber, dan waktu yang dipilih sudah sesuai.</p>
            <div class="divider my-3"></div>
            <div class="d-flex gap-2 align-items-start mb-3"><i class="bi bi-check-circle text-gold mt-1"></i><span class="small muted">Harga dan durasi dihitung dari data layanan.</span></div>
            <div class="d-flex gap-2 align-items-start mb-3"><i class="bi bi-check-circle text-gold mt-1"></i><span class="small muted">Jadwal yang bertabrakan akan ditolak.</span></div>
            <div class="d-flex gap-2 align-items-start"><i class="bi bi-check-circle text-gold mt-1"></i><span class="small muted">Riwayat reservasi dapat dilihat setelah booking dibuat.</span></div>
            <div class="helper-panel mt-4"><i class="bi bi-lock"></i>Data reservasi hanya dapat diakses oleh akun terkait dan admin.</div>
        </aside>
    </div>
</form>
@endsection
