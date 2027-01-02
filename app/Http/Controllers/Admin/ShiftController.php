<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\BarberSchedule;
use App\Models\BarberTimeOff;
use App\Models\BarbershopSetting;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShiftController extends Controller
{
    private const DAYS = [
        0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
        4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
    ];

    public function index(): View
    {
        return view('admin.shifts.index', [
            'barbers' => Barber::query()->with('schedules')->orderBy('name')->get(),
            'timeOffs' => BarberTimeOff::query()
                ->with('barber')
                ->whereDate('off_date', '>=', today())
                ->orderBy('off_date')
                ->orderBy('start_time')
                ->paginate(15),
            'days' => self::DAYS,
            'settings' => BarbershopSetting::current(),
        ]);
    }

    public function updateSchedule(Request $request, Barber $barber): RedirectResponse
    {
        $data = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'is_day_off' => ['required', 'boolean'],
            'start_time' => ['nullable', 'required_if:is_day_off,0', 'date_format:H:i'],
            'end_time' => ['nullable', 'required_if:is_day_off,0', 'date_format:H:i'],
            'break_start' => ['nullable', 'date_format:H:i'],
            'break_end' => ['nullable', 'date_format:H:i'],
        ]);
        $data += ['start_time' => null, 'end_time' => null, 'break_start' => null, 'break_end' => null];

        $day = (int) $data['day_of_week'];
        $isDayOff = $request->boolean('is_day_off');

        if (!$isDayOff) {
            if ($data['end_time'] <= $data['start_time']) {
                throw ValidationException::withMessages(['end_time' => 'Jam selesai harus setelah jam mulai.']);
            }
            if (filled($data['break_start']) xor filled($data['break_end'])) {
                throw ValidationException::withMessages(['break_start' => 'Isi jam mulai dan selesai istirahat sekaligus.']);
            }
            if (filled($data['break_start']) && (
                $data['break_start'] < $data['start_time']
                || $data['break_end'] > $data['end_time']
                || $data['break_end'] <= $data['break_start']
            )) {
                throw ValidationException::withMessages(['break_start' => 'Jam istirahat harus berada di dalam jam kerja.']);
            }
        } else {
            $data['start_time'] = $data['end_time'] = $data['break_start'] = $data['break_end'] = null;
        }

        BarbershopSetting::current();

        $result = DB::transaction(function () use ($barber, $data, $day, $isDayOff): string {
            $settings = BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            $lockedBarber = Barber::query()->whereKey($barber->id)->lockForUpdate()->firstOrFail();

            if (!$isDayOff && (
                $data['start_time'] < $settings->openingTime()
                || $data['end_time'] > $settings->closingTime()
            )) {
                return 'outside_shop_hours';
            }

            $bookings = $lockedBarber->bookings()
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->where('schedule_at', '>=', now())
                ->get(['id', 'schedule_at', 'duration_minutes']);

            $buffer = (int) config('barbershop.buffer_minutes', 10);
            foreach ($bookings as $booking) {
                $start = CarbonImmutable::parse($booking->schedule_at);
                if ($start->dayOfWeek !== $day) {
                    continue;
                }

                $end = $start->addMinutes((int) $booking->duration_minutes + $buffer);
                $outsideShift = $isDayOff
                    || $start->format('H:i') < $data['start_time']
                    || $end->format('H:i') > $data['end_time'];
                $hitsBreak = !$isDayOff && filled($data['break_start']) && filled($data['break_end'])
                    && $start->format('H:i') < $data['break_end']
                    && $end->format('H:i') > $data['break_start'];

                if ($outsideShift || $hitsBreak) {
                    return 'booking_conflict';
                }
            }

            BarberSchedule::query()->updateOrCreate(
                ['barber_id' => $lockedBarber->id, 'day_of_week' => $day],
                [
                    'start_time' => $data['start_time'],
                    'end_time' => $data['end_time'],
                    'break_start' => $data['break_start'],
                    'break_end' => $data['break_end'],
                    'is_day_off' => $isDayOff,
                ],
            );

            return 'saved';
        }, 3);

        if ($result === 'outside_shop_hours') {
            return redirect()->route('admin.shifts.index')->withErrors(['start_time' => 'Shift barber harus berada di dalam jam operasional barbershop.']);
        }
        if ($result === 'booking_conflict') {
            return redirect()->route('admin.shifts.index')->withErrors(['schedule' => 'Perubahan shift bertabrakan dengan booking aktif. Pindahkan booking tersebut terlebih dahulu.']);
        }

        return redirect()->route('admin.shifts.index')->with('success', 'Jadwal kerja barber berhasil diperbarui.');
    }

    public function storeTimeOff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'barber_id' => ['required', 'integer', 'exists:barbers,id'],
            'off_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['nullable', 'date_format:H:i', 'required_with:end_time'],
            'end_time' => ['nullable', 'date_format:H:i', 'required_with:start_time', 'after:start_time'],
            'reason' => ['nullable', 'string', 'max:160'],
        ]);
        $data += ['start_time' => null, 'end_time' => null];

        if (filled($data['start_time']) xor filled($data['end_time'])) {
            throw ValidationException::withMessages([
                'start_time' => 'Isi kedua jam untuk cuti sebagian hari. Kosongkan keduanya untuk cuti sehari penuh.',
            ]);
        }

        BarbershopSetting::current();
        $result = DB::transaction(function () use ($data): string {
            BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            $barber = Barber::query()->whereKey((int) $data['barber_id'])->lockForUpdate()->firstOrFail();

            $bookings = $barber->bookings()
                ->whereDate('schedule_at', $data['off_date'])
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->where('schedule_at', '>=', now())
                ->get(['id', 'schedule_at', 'duration_minutes']);

            $buffer = (int) config('barbershop.buffer_minutes', 10);
            foreach ($bookings as $booking) {
                $start = CarbonImmutable::parse($booking->schedule_at);
                $end = $start->addMinutes((int) $booking->duration_minutes + $buffer);

                if (!$data['start_time'] || !$data['end_time']) {
                    return 'booking_conflict';
                }

                $offStart = CarbonImmutable::parse($data['off_date'].' '.$data['start_time']);
                $offEnd = CarbonImmutable::parse($data['off_date'].' '.$data['end_time']);
                if ($start->lt($offEnd) && $end->gt($offStart)) {
                    return 'booking_conflict';
                }
            }

            BarberTimeOff::query()->create($data);

            return 'saved';
        }, 3);

        if ($result === 'booking_conflict') {
            return redirect()->route('admin.shifts.index')->withErrors(['time_off' => 'Cuti tersebut bertabrakan dengan booking aktif. Pindahkan booking terkait terlebih dahulu.']);
        }

        return redirect()->route('admin.shifts.index')->with('success', 'Cuti atau ketidakhadiran barber berhasil ditambahkan.');
    }

    public function destroyTimeOff(BarberTimeOff $timeOff): RedirectResponse
    {
        BarbershopSetting::current();
        DB::transaction(function () use ($timeOff): void {
            BarbershopSetting::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            Barber::query()->whereKey($timeOff->barber_id)->lockForUpdate()->firstOrFail();
            BarberTimeOff::query()->whereKey($timeOff->id)->lockForUpdate()->firstOrFail()->delete();
        }, 3);

        return redirect()->route('admin.shifts.index')->with('success', 'Jadwal cuti barber berhasil dihapus.');
    }
}
