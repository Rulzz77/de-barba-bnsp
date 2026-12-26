<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_booking_is_included_in_admin_income_report(): void
    {
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'phone' => '0800',
            'password' => 'password123', 'role' => 'admin',
        ]);
        $customer = User::create([
            'name' => 'Customer', 'email' => 'customer@example.test', 'phone' => '0812',
            'password' => 'password123', 'role' => 'customer',
        ]);
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $service = Service::create(['name' => 'Basic Cut', 'price' => 50000, 'duration_minutes' => 30, 'is_active' => true]);
        $booking = Booking::create([
            'user_id' => $customer->id, 'barber_id' => $barber->id,
            'booking_code' => 'DB-REPORT01', 'schedule_at' => now()->addDay(),
            'total_price' => 50000, 'duration_minutes' => 30, 'status' => 'completed',
        ]);
        $booking->services()->attach($service->id, ['price' => 50000, 'duration_minutes' => 30]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Rp50.000')
            ->assertSee('DB-REPORT01');
    }

    public function test_booking_status_can_follow_the_defined_workflow(): void
    {
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin2@example.test', 'phone' => '0800',
            'password' => 'password123', 'role' => 'admin',
        ]);
        $customer = User::create([
            'name' => 'Customer', 'email' => 'customer2@example.test', 'phone' => '0812',
            'password' => 'password123', 'role' => 'customer',
        ]);
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $booking = Booking::create([
            'user_id' => $customer->id, 'barber_id' => $barber->id,
            'booking_code' => 'DB-STATUS01', 'schedule_at' => now()->addDay(),
            'total_price' => 50000, 'duration_minutes' => 30, 'status' => 'pending',
        ]);

        $this->actingAs($admin)->patch(route('admin.bookings.status', $booking), ['status' => 'confirmed'])->assertRedirect();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'confirmed']);
    }
}
