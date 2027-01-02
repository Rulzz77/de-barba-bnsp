<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarberSchedule;
use App\Models\BarbershopSetting;
use App\Models\Booking;
use App\Models\ShopClosure;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const DAYS = [
        0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
        4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
    ];

    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => BarbershopSetting::current(),
            'days' => self::DAYS,
            'closures' => ShopClosure::query()
                ->whereDate('closed_date', '>=', today())
                ->orderBy('closed_date')
                ->paginate(15),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'closed_days' => ['nullable', 'array'],
            'closed_days.*' => ['required', 'integer', 'between:0,6', 'distinct'],
        ]);
        $closedDays = array_map('intval', $data['closed_days'] ?? []);

        BarbershopSetting::current();
        $result = DB::transaction(function () use ($data, $closedDays): string {
            $settings = BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            $openTime = $data['open_time'];
            $closeTime = $data['close_time'];

            foreach (BarberSchedule::query()->where('is_day_off', false)->get() as $schedule) {
                if (($schedule->start_time && substr($schedule->start_time, 0, 5) < $openTime)
                    || ($schedule->end_time && substr($schedule->end_time, 0, 5) > $closeTime)) {
                    return 'shift_conflict';
                }
            }

            $buffer = (int) config('barbershop.buffer_minutes', 10);
            $bookings = Booking::query()
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->where('schedule_at', '>=', now())
                ->get(['id', 'schedule_at', 'duration_minutes']);

            foreach ($bookings as $booking) {
                $start = CarbonImmutable::parse($booking->schedule_at);
                $end = $start->addMinutes((int) $booking->duration_minutes + $buffer);

                if (in_array($start->dayOfWeek, $closedDays, true)
                    || $start->format('H:i') < $openTime
                    || $end->format('H:i') > $closeTime
                    || ShopClosure::query()->whereDate('closed_date', $start->toDateString())->exists()) {
                    return 'booking_conflict';
                }
            }

            $settings->update([
                'open_time' => $openTime,
                'close_time' => $closeTime,
                'closed_days' => $closedDays,
            ]);

            return 'saved';
        }, 3);

        if ($result === 'shift_conflict') {
            return redirect()->route('admin.settings.index')->withErrors(['open_time' => 'Jam operasional baru berada di luar satu atau lebih shift barber yang sudah tersimpan. Perbarui shift terlebih dahulu.']);
        }
        if ($result === 'booking_conflict') {
            return redirect()->route('admin.settings.index')->withErrors(['open_time' => 'Pengaturan baru bertabrakan dengan booking aktif yang sudah ada. Pindahkan booking terkait terlebih dahulu.']);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Jam operasional dan hari tutup berhasil diperbarui.');
    }

    public function storeClosure(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'closed_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', Rule::unique('shop_closures', 'closed_date')],
            'reason' => ['nullable', 'string', 'max:160'],
        ]);

        BarbershopSetting::current();
        $hasBookings = DB::transaction(function () use ($data): bool {
            BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();

            $hasBookings = Booking::query()
                ->whereDate('schedule_at', $data['closed_date'])
                ->where('schedule_at', '>=', now())
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->exists();

            if (!$hasBookings) {
                ShopClosure::query()->create($data);
            }

            return $hasBookings;
        }, 3);

        if ($hasBookings) {
            return redirect()->route('admin.settings.index')->withErrors(['closed_date' => 'Tanggal tersebut masih memiliki booking aktif. Pindahkan booking terlebih dahulu sebelum menutup barbershop.']);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Tanggal libur khusus berhasil ditambahkan.');
    }

    public function destroyClosure(ShopClosure $closure): RedirectResponse
    {
        BarbershopSetting::current();
        DB::transaction(function () use ($closure): void {
            BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            ShopClosure::query()->whereKey($closure->id)->lockForUpdate()->firstOrFail()->delete();
        }, 3);

        return redirect()->route('admin.settings.index')->with('success', 'Tanggal libur khusus berhasil dihapus.');
    }
}
