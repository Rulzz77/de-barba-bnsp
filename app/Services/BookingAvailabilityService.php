<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\CarbonImmutable;

class BookingAvailabilityService
{
    /**
     * Return true when the requested service interval overlaps an active booking.
     * A short preparation buffer is added after every appointment.
     */
    public function isAvailable(
        int $barberId,
        CarbonImmutable $requestedStart,
        int $requestedDuration,
        ?int $ignoreBookingId = null,
    ): bool {
        $buffer = (int) config('barbershop.buffer_minutes', 10);
        $requestedEnd = $requestedStart->addMinutes($requestedDuration + $buffer);

        $bookings = Booking::query()
            ->where('barber_id', $barberId)
            ->where('schedule_at', '>=', $requestedStart->startOfDay())
            ->where('schedule_at', '<', $requestedStart->startOfDay()->addDay())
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

    public function isWithinOpeningHours(CarbonImmutable $start, int $duration): bool
    {
        $open = CarbonImmutable::parse($start->toDateString().' '.config('barbershop.open_time', '09:00'), $start->timezone);
        $close = CarbonImmutable::parse($start->toDateString().' '.config('barbershop.close_time', '21:00'), $start->timezone);
        $end = $start->addMinutes($duration + (int) config('barbershop.buffer_minutes', 10));

        return $start->greaterThanOrEqualTo($open) && $end->lessThanOrEqualTo($close);
    }
}
