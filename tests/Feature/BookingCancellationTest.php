<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingCancellationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setTime(10, 0));
    }

    private function customer(string $email): User
    {
        return User::create([
            'name' => 'Pelanggan',
            'email' => $email,
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }

    private function booking(User $customer, string $status = 'pending', int $minutesAhead = 180): Booking
    {
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);

        return Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-CANCEL01',
            'schedule_at' => now()->addMinutes($minutesAhead),
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => $status,
        ]);
    }

    public function test_customer_can_cancel_their_own_booking_before_the_cutoff(): void
    {
        $customer = $this->customer('owner-cancel@example.test');
        $booking = $this->booking($customer);

        $this->actingAs($customer)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'cancelled']);
    }

    public function test_customer_cannot_cancel_another_customers_booking(): void
    {
        $owner = $this->customer('owner-cancel-2@example.test');
        $other = $this->customer('other-cancel@example.test');
        $booking = $this->booking($owner);

        $this->actingAs($other)
            ->patch(route('bookings.cancel', $booking))
            ->assertNotFound();

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'pending']);
    }

    public function test_customer_cannot_cancel_inside_the_cancellation_cutoff(): void
    {
        $customer = $this->customer('late-cancel@example.test');
        $booking = $this->booking($customer, minutesAhead: 59);

        $this->actingAs($customer)
            ->patch(route('bookings.cancel', $booking))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'pending']);
    }

    public function test_customer_cannot_cancel_a_booking_that_is_already_completed(): void
    {
        $customer = $this->customer('completed-cancel@example.test');
        $booking = $this->booking($customer, status: 'completed');

        $this->actingAs($customer)
            ->patch(route('bookings.cancel', $booking))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'completed']);
    }
}
