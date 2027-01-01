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

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'phone' => '0800',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function customer(): User
    {
        return User::create([
            'name' => 'Customer',
            'email' => 'customer@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }

    private function booking(User $customer, Barber $barber, string $code, string $status, int $price = 50000): Booking
    {
        return Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => $code,
            'schedule_at' => now()->addDay(),
            'total_price' => $price,
            'duration_minutes' => 30,
            'status' => $status,
        ]);
    }

    public function test_completed_booking_is_included_in_admin_income_report(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $service = Service::create([
            'name' => 'Basic Cut',
            'price' => 50000,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);
        $booking = $this->booking($customer, $barber, 'DB-REPORT01', 'completed');
        $booking->services()->attach($service->id, [
            'price' => 50000,
            'duration_minutes' => 30,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Rp50.000')
            ->assertSee('DB-REPORT01');
    }

    public function test_only_completed_bookings_contribute_to_income_report(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);

        $completed = $this->booking($customer, $barber, 'DB-DONE0001', 'completed', 50000);
        $this->booking($customer, $barber, 'DB-PENDING1', 'pending', 90000);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Rp50.000')
            ->assertSee('DB-DONE0001')
            ->assertDontSee('DB-PENDING1');

        $this->assertSame(50000, (int) Booking::query()->where('status', 'completed')->sum('total_price'));
        $this->assertSame('completed', $completed->fresh()->status);
    }

    public function test_booking_status_must_follow_the_defined_transition_order(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $booking = $this->booking($customer, $barber, 'DB-STATUS01', 'pending');

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), ['status' => 'completed'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
        ]);

        $this->patch(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
            ->assertSessionHas('success');

        $this->patch(route('admin.bookings.status', $booking), ['status' => 'completed'])
            ->assertSessionHas('error');

        $this->patch(route('admin.bookings.status', $booking), ['status' => 'in_progress'])
            ->assertSessionHas('success');

        $this->patch(route('admin.bookings.status', $booking), ['status' => 'completed'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'completed',
        ]);
    }

    public function test_cancelled_booking_cannot_be_reopened(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $booking = $this->booking($customer, $barber, 'DB-CANCEL01', 'cancelled');

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
    }
}
