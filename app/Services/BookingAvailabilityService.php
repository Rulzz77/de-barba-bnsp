<?php

namespace App\Services;

use App\Models\Barber;
use App\Models\BarberSchedule;
use App\Models\BarberTimeOff;
use App\Models\BarbershopSetting;
use App\Models\Booking;
use App\Models\ShopClosure;
use Carbon\CarbonImmutable;

class BookingAvailabilityService
{
    /**
     * Return true when the requested service interval overlaps an active booking.
     * A configurable preparation buffer is added after every appointment.
     */
    public function isAvailable(
        int $barberId,
        CarbonImmutable $requestedStart,
        int $requestedDuration,
        ?int $ignoreBookingId = null,
    ): bool {
        $buffer = (int) config('barbershop.buffer_minutes', 10);
        $requestedEnd = $requestedStart->addMinutes($requestedDuration + $buffer);
        $dayStart = $requestedStart->startOfDay();
        $dayEnd = $dayStart->addDay();

        $bookings = Booking::query()
            ->where('barber_id', $barberId)
            ->where('schedule_at', '>=', $dayStart)
            ->where('schedule_at', '<', $requestedEnd)
            ->where('schedule_at', '<', $dayEnd)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->when($ignoreBookingId, fn ($query) => $query->where('id', '!=', $ignoreBookingId))
            ->get(['id', 'schedule_at', 'duration_minutes']);

        foreach ($bookings as $booking) {
            $existingStart = CarbonImmutable::parse($booking->schedule_at);
            $existingEnd = $existingStart->addMinutes((int) $booking->duration_minutes + $buffer);

            if ($requestedStart->lt($existingEnd) && $requestedEnd->gt($existingStart)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check shop opening days/hours, a barber's weekly shift and break,
     * and any one-off time off. Returns a customer-facing issue when blocked.
     */
    public function scheduleIssue(
        Barber $barber,
        CarbonImmutable $start,
        int $duration,
        ?BarbershopSetting $settings = null,
    ): ?string {
        $settings ??= BarbershopSetting::current();
        $day = $start->dayOfWeek;
        $date = $start->toDateString();
        $closedDays = array_map('intval', (array) ($settings->closed_days ?? []));

        if (in_array($day, $closedDays, true)) {
            return 'Barbershop tutup pada hari yang dipilih.';
        }

        if (ShopClosure::query()->whereDate('closed_date', $date)->exists()) {
            return 'Barbershop libur pada tanggal tersebut.';
        }

        $buffer = (int) config('barbershop.buffer_minutes', 10);
        $end = $start->addMinutes($duration + $buffer);
        $shopOpen = $this->atTime($start, $settings->openingTime());
        $shopClose = $this->atTime($start, $settings->closingTime());

        if ($start->lt($shopOpen) || $end->gt($shopClose)) {
            return 'Pilih waktu yang masih berada di dalam jam operasional barbershop.';
        }

        $schedule = BarberSchedule::query()
            ->where('barber_id', $barber->id)
            ->where('day_of_week', $day)
            ->first();

        if ($schedule?->is_day_off) {
            return 'Barber tersebut libur pada hari yang dipilih. Silakan pilih barber atau hari lain.';
        }

        $shiftStart = $this->atTime($start, $schedule?->start_time ?: $settings->openingTime());
        $shiftEnd = $this->atTime($start, $schedule?->end_time ?: $settings->closingTime());

        if ($start->lt($shiftStart) || $end->gt($shiftEnd)) {
            return 'Waktu yang dipilih berada di luar jadwal kerja barber tersebut.';
        }

        if ($schedule?->break_start && $schedule?->break_end) {
            $breakStart = $this->atTime($start, $schedule->break_start);
            $breakEnd = $this->atTime($start, $schedule->break_end);

            if ($start->lt($breakEnd) && $end->gt($breakStart)) {
                return 'Jadwal tersebut bertabrakan dengan waktu istirahat barber.';
            }
        }

        $timeOffs = BarberTimeOff::query()
            ->where('barber_id', $barber->id)
            ->whereDate('off_date', $date)
            ->get();

        foreach ($timeOffs as $timeOff) {
            if (! $timeOff->start_time || ! $timeOff->end_time) {
                return 'Barber tidak tersedia pada tanggal tersebut.';
            }

            $offStart = $this->atTime($start, $timeOff->start_time);
            $offEnd = $this->atTime($start, $timeOff->end_time);

            if ($start->lt($offEnd) && $end->gt($offStart)) {
                return 'Jadwal tersebut bertabrakan dengan waktu cuti barber.';
            }
        }

        return null;
    }

    public function isWithinOpeningHours(
        CarbonImmutable $start,
        int $duration,
        ?BarbershopSetting $settings = null,
    ): bool {
        $settings ??= BarbershopSetting::current();
        $end = $start->addMinutes($duration + (int) config('barbershop.buffer_minutes', 10));

        return $start->greaterThanOrEqualTo($this->atTime($start, $settings->openingTime()))
            && $end->lessThanOrEqualTo($this->atTime($start, $settings->closingTime()));
    }

    private function atTime(CarbonImmutable $date, string $time): CarbonImmutable
    {
        return CarbonImmutable::parse(
            $date->toDateString().' '.substr($time, 0, 5),
            $date->timezone,
        );
    }
}
