<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->startOfDay());
    }

    private function customer(): User
    {
        return User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'customer-availability@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }

    private function barber(): Barber
    {
        return Barber::create(['name' => 'Raka', 'is_active' => true]);
    }

    private function service(): Service
    {
        return Service::create([
            'name' => 'Basic Cut',
            'price' => 40000,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);
    }

    private function existingBooking(User $customer, Barber $barber, string $status): Booking
    {
        return Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-OLD00001',
            'schedule_at' => now()->addDay()->setTime(11, 0),
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => $status,
        ]);
    }

    private function requestBooking(User $customer, Barber $barber, Service $service, string $time)
    {
        return $this->actingAs($customer)->post(route('bookings.store'), [
            'service_ids' => [$service->id],
            'barber_id' => $barber->id,
            'schedule_at' => now()->addDay()->setTimeFromTimeString($time)->format('Y-m-d\\TH:i'),
        ]);
    }

    public function test_cancelled_booking_does_not_block_its_previous_time_slot(): void
    {
        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();
        $this->existingBooking($customer, $barber, 'cancelled');

        $this->requestBooking($customer, $barber, $service, '11:00')
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_preparation_buffer_blocks_a_booking_that_starts_too_early(): void
    {
        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();
        $this->existingBooking($customer, $barber, 'confirmed');

        $this->requestBooking($customer, $barber, $service, '11:35')
            ->assertSessionHasErrors('schedule_at');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_booking_is_allowed_at_the_exact_end_of_the_preparation_buffer(): void
    {
        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();
        $this->existingBooking($customer, $barber, 'confirmed');

        $this->requestBooking($customer, $barber, $service, '11:40')
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseCount('bookings', 2);
    }
}
