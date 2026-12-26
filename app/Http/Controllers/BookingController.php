<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Booking;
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
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'barber_id' => ['required', 'integer', 'exists:barbers,id'],
            'schedule_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $barber = Barber::query()->whereKey($data['barber_id'])->where('is_active', true)->first();
        if (!$barber) {
            throw ValidationException::withMessages(['barber_id' => 'Barber tidak tersedia.']);
        }

        $services = Service::query()
            ->whereIn('id', $data['service_ids'])
            ->where('is_active', true)
            ->get();

        if ($services->count() !== count($data['service_ids'])) {
            throw ValidationException::withMessages(['service_ids' => 'Ada layanan yang tidak aktif atau tidak ditemukan.']);
        }

        $totalPrice = $this->calculator->total($services);
        $duration = $this->calculator->duration($services);
        $scheduleAt = CarbonImmutable::parse($data['schedule_at']);

        if (!$this->availability->isWithinOpeningHours($scheduleAt, $duration)) {
            throw ValidationException::withMessages(['schedule_at' => 'Pilih waktu yang sesuai dengan jam operasional 09.00–21.00.']);
        }

        $booking = DB::transaction(function () use ($request, $barber, $services, $data, $totalPrice, $duration, $scheduleAt): Booking {
            // Lock barber row so concurrent requests for the same barber are serialized.
            Barber::query()->whereKey($barber->id)->lockForUpdate()->firstOrFail();

            if (!$this->availability->isAvailable($barber->id, $scheduleAt, $duration)) {
                throw ValidationException::withMessages(['schedule_at' => 'Jadwal barber sudah terisi. Silakan pilih waktu lain.']);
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

            foreach ($services as $service) {
                $booking->services()->attach($service->id, [
                    'price' => $service->price,
                    'duration_minutes' => $service->duration_minutes,
                ]);
            }

            return $booking;
        });

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibuat: '.$booking->booking_code);
    }
}
