<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    private const ALLOWED_TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['in_progress', 'cancelled'],
        'in_progress' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(Booking::STATUSES)],
            'q' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $bookings = Booking::query()
            ->with(['customer', 'barber', 'services'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('booking_code', 'like', '%'.$search.'%')
                        ->orWhereHas('customer', function ($customer) use ($search): void {
                            $customer->where('name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('barber', fn ($barber) => $barber->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('schedule_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('schedule_at', '<=', $date))
            ->orderBy('schedule_at', $filters['sort'] ?? 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'filters'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Booking::STATUSES)],
        ]);

        $updated = DB::transaction(function () use ($booking, $data): bool {
            $lockedBooking = Booking::query()
                ->whereKey($booking->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $allowedStatuses = self::ALLOWED_TRANSITIONS[$lockedBooking->status] ?? [];

            if (! in_array($data['status'], $allowedStatuses, true)) {
                return false;
            }

            $lockedBooking->status = $data['status'];
            $lockedBooking->save();

            return true;
        }, 3);

        if (! $updated) {
            return back()->with('error', 'Perubahan status tidak diizinkan. Muat ulang daftar booking dan ikuti urutan proses.');
        }

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }
}
