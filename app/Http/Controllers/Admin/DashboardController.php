<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayStart = now(config('app.timezone'))->startOfDay();
        $tomorrowStart = $todayStart->copy()->addDay();
        $monthStart = $todayStart->copy()->startOfMonth();
        $nextMonthStart = $monthStart->copy()->addMonth();

        // Aggregate booking metrics in one database round-trip instead of
        // running separate COUNT/SUM statements for each dashboard card.
        $bookingMetrics = Booking::query()
            ->selectRaw(
                'COUNT(*) AS total_bookings,
                 COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS pending_bookings,
                 COALESCE(SUM(CASE WHEN schedule_at >= ? AND schedule_at < ? THEN 1 ELSE 0 END), 0) AS today_bookings,
                 COALESCE(SUM(CASE WHEN status = ? THEN total_price ELSE 0 END), 0) AS total_income,
                 COALESCE(SUM(CASE WHEN status = ? AND schedule_at >= ? AND schedule_at < ? THEN total_price ELSE 0 END), 0) AS monthly_income',
                [
                    'pending',
                    $todayStart->format('Y-m-d H:i:s'),
                    $tomorrowStart->format('Y-m-d H:i:s'),
                    'completed',
                    'completed',
                    $monthStart->format('Y-m-d H:i:s'),
                    $nextMonthStart->format('Y-m-d H:i:s'),
                ],
            )
            ->first();

        return view('admin.dashboard', [
            'totalCustomers' => User::query()->where('role', 'customer')->count(),
            'totalServices' => Service::query()->where('is_active', true)->count(),
            'totalBarbers' => Barber::query()->where('is_active', true)->count(),
            'totalBookings' => (int) $bookingMetrics->total_bookings,
            'pendingBookings' => (int) $bookingMetrics->pending_bookings,
            'todayBookings' => (int) $bookingMetrics->today_bookings,
            'totalIncome' => (int) $bookingMetrics->total_income,
            'monthlyIncome' => (int) $bookingMetrics->monthly_income,
            'latestBookings' => Booking::query()
                ->with(['customer', 'barber'])
                ->latest('created_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
