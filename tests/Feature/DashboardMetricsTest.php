<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_separates_today_activity_and_current_month_income(): void
    {
        $this->travelTo(now(config('app.timezone'))->setDate(2027, 1, 15)->setTime(10, 0));

        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-metrics@example.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
        $customer = User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'customer-metrics@example.test',
            'password' => 'password123',
            'role' => 'customer',
        ]);
        $barber = Barber::create(['name' => 'Barber Uji', 'is_active' => true]);

        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-TODAY001',
            'schedule_at' => now()->setTime(11, 0),
            'total_price' => 60000,
            'duration_minutes' => 30,
            'status' => 'completed',
        ]);
        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-PENDING1',
            'schedule_at' => now()->setTime(13, 0),
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'pending',
        ]);
        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-LASTMON1',
            'schedule_at' => now()->subMonth()->setTime(11, 0),
            'total_price' => 50000,
            'duration_minutes' => 30,
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalBookings', 3)
            ->assertViewHas('pendingBookings', 1)
            ->assertViewHas('todayBookings', 2)
            ->assertViewHas('totalIncome', 110000)
            ->assertViewHas('monthlyIncome', 60000);
    }
}
