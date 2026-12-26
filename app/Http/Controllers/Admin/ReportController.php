<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $query = Booking::query()
            ->with(['customer', 'barber'])
            ->where('status', 'completed')
            ->when($filters['start_date'] ?? null, fn ($builder, $date) => $builder->whereDate('schedule_at', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($builder, $date) => $builder->whereDate('schedule_at', '<=', $date));

        $totalIncome = (clone $query)->sum('total_price');
        $bookings = $query->latest('schedule_at')->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('bookings', 'totalIncome', 'filters'));
    }
}
