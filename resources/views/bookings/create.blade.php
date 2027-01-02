@extends('layouts.app')
@section('title', 'Buat Reservasi')
@section('content')
<div class="page-heading booking-page-heading">
    <div><span class="eyebrow">RESERVASI</span><h1 class="page-title">Buat reservasi</h1><p class="page-subtitle">Pilih layanan, barber, tanggal, dan waktu kunjungan. Total dan durasi akan dihitung otomatis.</p></div>
    <a class="btn btn-quiet" href="{{ route('bookings.index') }}"><i class="bi bi-clock-history me-2"></i>Riwayat Reservasi</a>
</div>

@if($services->isEmpty() || $barbers->isEmpty())
    <div class="alert alert-warning mb-4" role="status"><i class="bi bi-info-circle-fill me-2"></i>Reservasi belum dapat dibuat karena layanan atau barber aktif belum tersedia. Silakan hubungi admin.</div>
@endif

<form method="POST" action="{{ route('bookings.store') }}" class="booking-form">
    @csrf
    <div class="booking-grid">
        <div class="surface surface-pad booking-main-panel">
            <div class="booking-step">
                <div class="form-section-title"><span class="step-number">01</span><span><strong>Pilih layanan</strong><small>Pilih satu atau beberapa layanan.</small></span></div>
                <div class="d-grid gap-2">
                    @forelse($services as $service)
                        <label class="booking-option luxe-booking-option" for="service-{{ $service->id }}">
                            <span class="booking-option-main"><span class="booking-option-name">{{ $service->name }}</span><span class="booking-option-meta">{{ $service->duration_minutes }} menit · {{ $service->description ?: 'Layanan barbershop' }}</span></span>
                            <span class="booking-option-end"><span class="booking-option-price">Rp{{ number_format($service->price, 0, ',', '.') }}</span><input class="form-check-input js-service-choice" id="service-{{ $service->id }}" type="checkbox" name="service_ids[]" value="{{ $service->id }}" data-price="{{ $service->price }}" data-duration="{{ $service->duration_minutes }}" @checked(in_array($service->id, old('service_ids', [])))></span>
                        </label>
                    @empty
                        <div class="helper-panel"><i class="bi bi-info-circle"></i>Belum ada layanan aktif. Silakan hubungi admin.</div>
                    @endforelse
                </div>
            </div>

            <div class="booking-divider"></div>
            <div class="booking-step">
                <div class="form-section-title"><span class="step-number">02</span><span><strong>Pilih barber</strong><small>Pilih barber yang tersedia.</small></span></div>
                <label class="form-label" for="barber_id">Barber pilihan</label>
                <select class="form-select" id="barber_id" name="barber_id" required>
                    <option value="">Pilih barber</option>
                    @foreach($barbers as $barber)
                        <option value="{{ $barber->id }}" @selected(old('barber_id') == $barber->id)>{{ $barber->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="booking-divider"></div>
            <div class="booking-step">
                <div class="form-section-title"><span class="step-number">03</span><span><strong>Tentukan jadwal</strong><small>Pilih tanggal dan waktu kunjungan.</small></span></div>
                <label class="form-label" for="schedule_at">Tanggal dan waktu</label>
                <input class="form-control" id="schedule_at" type="datetime-local" name="schedule_at" value="{{ old('schedule_at') }}" min="{{ now(config('app.timezone'))->addMinutes((int) config('barbershop.minimum_notice_minutes', 30))->format('Y-m-d\\TH:i') }}" required>
                <span class="form-hint"><i class="bi bi-clock me-1"></i>Jam layanan {{ str_replace(':', '.', config('barbershop.open_time', '09:00')) }}–{{ str_replace(':', '.', config('barbershop.close_time', '21:00')) }} WIB. Jadwal diperiksa kembali saat reservasi dikirim.</span>
            </div>

            <div class="booking-divider"></div>
            <div class="booking-step">
                <label class="form-label" for="notes">Catatan untuk barber <span class="muted fw-normal">(opsional)</span></label>
                <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="500" placeholder="Ceritakan preferensi potongan atau detail yang perlu diperhatikan.">{{ old('notes') }}</textarea>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-brand btn-lg" type="submit" @disabled($services->isEmpty() || $barbers->isEmpty())>Kirim Reservasi <i class="bi bi-arrow-up-right ms-2"></i></button>
                <a class="btn btn-quiet btn-lg" href="{{ route('bookings.index') }}">Kembali</a>
            </div>
        </div>

        <aside class="booking-aside luxe-booking-aside">
            <span class="booking-summary-label">RINGKASAN RESERVASI</span>
            <div class="booking-summary-title">Ringkasan reservasi</div>
            <div class="booking-summary-count"><span id="selected-count">0 layanan dipilih</span><i class="bi bi-receipt-cutoff"></i></div>
            <div id="selected-services" class="selected-services"><span class="summary-empty">Pilih satu atau lebih layanan untuk melihat ringkasan.</span></div>
            <div class="booking-summary-total"><span>Estimasi total</span><strong id="estimated-total">Rp0</strong></div>
            <div class="booking-summary-duration"><span><i class="bi bi-clock me-2"></i>Estimasi durasi</span><strong id="estimated-duration">0 menit</strong></div>
            <div class="booking-summary-note"><i class="bi bi-shield-check"></i><span>Harga dan durasi final dihitung kembali oleh server saat reservasi dikirim.</span></div>
            <div class="booking-summary-foot">DE BARBA BARBERSHOP</div>
        </aside>
    </div>
</form>
@endsection

@push('scripts')
<script>
(() => {
    const choices = Array.from(document.querySelectorAll('.js-service-choice'));
    const list = document.getElementById('selected-services');
    const count = document.getElementById('selected-count');
    const total = document.getElementById('estimated-total');
    const duration = document.getElementById('estimated-duration');

    if (!choices.length || !list || !count || !total || !duration) return;

    const money = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    const render = () => {
        const selected = choices.filter((choice) => choice.checked);
        const price = selected.reduce((sum, choice) => sum + Number(choice.dataset.price || 0), 0);
        const minutes = selected.reduce((sum, choice) => sum + Number(choice.dataset.duration || 0), 0);

        count.textContent = selected.length + (selected.length === 1 ? ' layanan dipilih' : ' layanan dipilih');
        total.textContent = 'Rp' + money.format(price);
        duration.textContent = minutes + ' menit';
        list.replaceChildren();

        if (!selected.length) {
            const empty = document.createElement('span');
            empty.className = 'summary-empty';
            empty.textContent = 'Pilih satu atau lebih layanan untuk melihat ringkasan.';
            list.append(empty);
            return;
        }

        selected.forEach((choice) => {
            const label = choice.closest('label')?.querySelector('.booking-option-name')?.textContent?.trim() || 'Layanan';
            const item = document.createElement('div');
            item.className = 'selected-service-item';
            const name = document.createElement('span');
            name.textContent = label;
            const amount = document.createElement('strong');
            amount.textContent = 'Rp' + money.format(Number(choice.dataset.price || 0));
            item.append(name, amount);
            list.append(item);
        });
    };

    choices.forEach((choice) => choice.addEventListener('change', render));
    render();
})();
</script>
@endpush
