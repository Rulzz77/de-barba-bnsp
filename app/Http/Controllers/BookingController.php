<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\BarbershopSetting;
use App\Models\Service;
use App\Services\BookingAvailabilityService;
use App\Services\ServiceCostCalculator;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(
        private readonly ServiceCostCalculator $calculator,
        private readonly BookingAvailabilityService $availability,
    ) {
    }

    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['barber', 'services'])
            ->where('user_id', $request->user()->id)
            ->latest('schedule_at')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(): View
    {
        return view('bookings.create', [
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'barbers' => Barber::query()->where('is_active', true)->orderBy('name')->get(),
            'settings' => BarbershopSetting::current(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'barber_id' => ['required', 'integer', 'exists:barbers,id'],
            'schedule_at' => ['required', 'string', 'max:16', 'date_format:Y-m-d\\TH:i', 'after:now'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $timezone = config('app.timezone');
        $scheduleAt = CarbonImmutable::createFromFormat('!Y-m-d\\TH:i', $data['schedule_at'], $timezone);
        $minimumNotice = (int) config('barbershop.minimum_notice_minutes', 30);

        if ($scheduleAt->lt(now($timezone)->addMinutes($minimumNotice))) {
            throw ValidationException::withMessages([
                'schedule_at' => "Reservasi harus dibuat minimal {$minimumNotice} menit sebelum waktu kunjungan.",
            ]);
        }

        // Ensure the singleton settings row exists before taking its lock.
        BarbershopSetting::current();

        $booking = DB::transaction(function () use ($request, $data, $scheduleAt): Booking {
            // Booking, settings, shift and time-off changes use the same lock order.
            $settings = BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();

            $barber = Barber::query()
                ->whereKey($data['barber_id'])
                ->lockForUpdate()
                ->first();

            if (!$barber || !$barber->is_active) {
                throw ValidationException::withMessages([
                    'barber_id' => 'Barber tidak tersedia. Silakan pilih barber yang aktif.',
                ]);
            }

            $services = Service::query()
                ->whereIn('id', $data['service_ids'])
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($services->count() !== count($data['service_ids'])) {
                throw ValidationException::withMessages([
                    'service_ids' => 'Ada layanan yang tidak aktif atau tidak ditemukan. Muat ulang pilihan layanan.',
                ]);
            }

            $totalPrice = $this->calculator->total($services);
            $duration = $this->calculator->duration($services);
            $scheduleIssue = $this->availability->scheduleIssue($barber, $scheduleAt, $duration, $settings);

            if ($scheduleIssue !== null) {
                throw ValidationException::withMessages(['schedule_at' => $scheduleIssue]);
            }

            if (!$this->availability->isAvailable($barber->id, $scheduleAt, $duration)) {
                throw ValidationException::withMessages([
                    'schedule_at' => 'Jadwal barber sudah terisi. Silakan pilih waktu lain.',
                ]);
            }

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'barber_id' => $barber->id,
                'booking_code' => 'DB-'.Str::upper(Str::random(8)),
                'schedule_at' => $scheduleAt,
                'total_price' => $totalPrice,
                'duration_minutes' => $duration,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            $serviceSnapshots = $services->mapWithKeys(fn (Service $service): array => [
                $service->id => [
                    'price' => $service->price,
                    'duration_minutes' => $service->duration_minutes,
                ],
            ])->all();

            $booking->services()->attach($serviceSnapshots);

            return $booking;
        }, 3);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat: '.$booking->booking_code);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        BarbershopSetting::current();

        $message = DB::transaction(function () use ($request, $booking): ?string {
            BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            Barber::query()->whereKey($booking->barber_id)->lockForUpdate()->firstOrFail();

            $lockedBooking = Booking::query()
                ->whereKey($booking->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->user_id !== $request->user()->id) {
                abort(404);
            }

            if (!in_array($lockedBooking->status, ['pending', 'confirmed'], true)) {
                return 'Booking ini tidak lagi dapat dibatalkan melalui akun pelanggan.';
            }

            $cutoff = (int) config('barbershop.booking_cancellation_cutoff_minutes', 60);
            if ($lockedBooking->schedule_at->lessThanOrEqualTo(now()->addMinutes($cutoff))) {
                return "Pembatalan mandiri hanya tersedia lebih dari {$cutoff} menit sebelum jadwal.";
            }

            $lockedBooking->status = 'cancelled';
            $lockedBooking->save();

            return null;
        }, 3);

        if ($message !== null) {
            return redirect()->route('bookings.index')->with('error', $message);
        }

        return redirect()->route('bookings.index')->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
