<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['status' => ['nullable', Rule::in(Booking::STATUSES)]]);
        $bookings = Booking::query()
            ->with(['customer', 'barber', 'services'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('schedule_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'filters'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Booking::STATUSES)]]);
        $allowed = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (!in_array($data['status'], $allowed[$booking->status] ?? [], true)) {
            return back()->with('error', 'Perubahan status tersebut tidak diizinkan.');
        }

        $booking->update(['status' => $data['status']]);
        return back()->with('success', 'Status booking berhasil diperbarui.');
    }
}
