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
        return view('admin.dashboard', [
            'totalCustomers' => User::query()->where('role', 'customer')->count(),
            'totalServices' => Service::query()->where('is_active', true)->count(),
            'totalBarbers' => Barber::query()->where('is_active', true)->count(),
            'totalBookings' => Booking::query()->count(),
            'pendingBookings' => Booking::query()->where('status', 'pending')->count(),
            'totalIncome' => Booking::query()->where('status', 'completed')->sum('total_price'),
            'latestBookings' => Booking::query()->with(['customer', 'barber'])->latest()->limit(8)->get(),
        ]);
    }
}
