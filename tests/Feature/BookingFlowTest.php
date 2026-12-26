<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_a_booking_and_system_calculates_total(): void
    {
        $customer = User::create([
            'name' => 'Dina', 'email' => 'dina@example.test', 'phone' => '0812',
            'password' => 'password123', 'role' => 'customer',
        ]);
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $service = Service::create([
            'name' => 'Basic Cut', 'price' => 40000, 'duration_minutes' => 30, 'is_active' => true,
        ]);

        $response = $this->actingAs($customer)->post(route('bookings.store'), [
            'service_ids' => [$service->id],
            'barber_id' => $barber->id,
            'schedule_at' => now()->addDays(1)->setTime(11, 0)->format('Y-m-d\\TH:i'),
            'notes' => 'Potongan rapi.',
        ]);

        $response->assertRedirect(route('bookings.index'));
        $this->assertDatabaseHas('bookings', [
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'pending',
        ]);
        $this->assertDatabaseCount('booking_details', 1);
    }

    public function test_customer_cannot_book_overlapping_time_for_the_same_barber(): void
    {
        $customer = User::create([
            'name' => 'Dina', 'email' => 'dina2@example.test', 'phone' => '0812',
            'password' => 'password123', 'role' => 'customer',
        ]);
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $service = Service::create([
            'name' => 'Basic Cut', 'price' => 40000, 'duration_minutes' => 45, 'is_active' => true,
        ]);
        $start = now()->addDays(1)->setTime(11, 0);
        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-EXIST001',
            'schedule_at' => $start,
            'total_price' => 40000,
            'duration_minutes' => 45,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($customer)->from(route('bookings.create'))->post(route('bookings.store'), [
            'service_ids' => [$service->id],
            'barber_id' => $barber->id,
            'schedule_at' => $start->copy()->addMinutes(15)->format('Y-m-d\\TH:i'),
        ]);

        $response->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_customer_cannot_access_admin_pages(): void
    {
        $customer = User::create([
            'name' => 'Dina', 'email' => 'dina3@example.test', 'phone' => '0812',
            'password' => 'password123', 'role' => 'customer',
        ]);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }
}
