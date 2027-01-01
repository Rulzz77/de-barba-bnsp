<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\CarbonImmutable;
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

        $timezone = config('app.timezone');
        $startAt = isset($filters['start_date'])
            ? CarbonImmutable::createFromFormat('!Y-m-d', $filters['start_date'], $timezone)
            : null;
        $endExclusive = isset($filters['end_date'])
            ? CarbonImmutable::createFromFormat('!Y-m-d', $filters['end_date'], $timezone)->addDay()
            : null;

        // Use an inclusive start and exclusive next-day boundary so the
        // schedule_at indexes can be used (unlike WHERE DATE(schedule_at)).
        $query = Booking::query()
            ->with(['customer', 'barber'])
            ->where('status', 'completed')
            ->when($startAt, fn ($builder) => $builder->where('schedule_at', '>=', $startAt->format('Y-m-d H:i:s')))
            ->when($endExclusive, fn ($builder) => $builder->where('schedule_at', '<', $endExclusive->format('Y-m-d H:i:s')));

        $totalIncome = (clone $query)->sum('total_price');
        $bookings = $query->latest('schedule_at')->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('bookings', 'totalIncome', 'filters'));
    }
}
