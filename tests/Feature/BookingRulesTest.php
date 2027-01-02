<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingRulesTest extends TestCase
{
    use RefreshDatabase;

    private function customer(string $email = 'customer@example.test'): User
    {
        return User::create([
            'name' => 'Pelanggan Uji',
            'email' => $email,
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }

    private function barber(bool $active = true): Barber
    {
        return Barber::create([
            'name' => 'Barber Uji',
            'is_active' => $active,
        ]);
    }

    private function service(int $duration = 30): Service
    {
        return Service::create([
            'name' => 'Layanan Uji',
            'price' => 35000,
            'duration_minutes' => $duration,
            'is_active' => true,
        ]);
    }

    public function test_customer_cannot_book_a_deactivated_barber(): void
    {
        $customer = $this->customer();
        $barber = $this->barber(active: false);
        $service = $this->service();

        $response = $this->actingAs($customer)
            ->from(route('bookings.create'))
            ->post(route('bookings.store'), [
                'service_ids' => [$service->id],
                'barber_id' => $barber->id,
                'schedule_at' => now()->addDay()->setTime(11, 0)->format('Y-m-d\\TH:i'),
            ]);

        $response->assertSessionHasErrors('barber_id');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_customer_cannot_book_a_service_that_would_finish_after_closing_time(): void
    {
        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service(duration: 60);

        $response = $this->actingAs($customer)
            ->from(route('bookings.create'))
            ->post(route('bookings.store'), [
                'service_ids' => [$service->id],
                'barber_id' => $barber->id,
                'schedule_at' => now()->addDay()->setTime(20, 30)->format('Y-m-d\\TH:i'),
            ]);

        $response->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_must_be_created_at_least_the_configured_notice_before_its_start(): void
    {
        $this->travelTo(now(config('app.timezone'))->setTime(10, 0));

        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();

        $response = $this->actingAs($customer)
            ->from(route('bookings.create'))
            ->post(route('bookings.store'), [
                'service_ids' => [$service->id],
                'barber_id' => $barber->id,
                'schedule_at' => now(config('app.timezone'))->addMinutes(29)->format('Y-m-d\\TH:i'),
            ]);

        $response->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_is_allowed_at_the_exact_minimum_notice_boundary(): void
    {
        $this->travelTo(now(config('app.timezone'))->setTime(10, 0));

        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();

        $this->actingAs($customer)
            ->post(route('bookings.store'), [
                'service_ids' => [$service->id],
                'barber_id' => $barber->id,
                'schedule_at' => now(config('app.timezone'))->addMinutes(30)->format('Y-m-d\\TH:i'),
            ])
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_customer_only_sees_their_own_booking_history(): void
    {
        $customer = $this->customer();
        $anotherCustomer = $this->customer('another@example.test');
        $barber = $this->barber();

        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-OWN00001',
            'schedule_at' => now()->addDay(),
            'total_price' => 35000,
            'duration_minutes' => 30,
            'status' => 'pending',
        ]);

        Booking::create([
            'user_id' => $anotherCustomer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-OTHER001',
            'schedule_at' => now()->addDays(2),
            'total_price' => 35000,
            'duration_minutes' => 30,
            'status' => 'pending',
        ]);

        $this->actingAs($customer)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('DB-OWN00001')
            ->assertDontSee('DB-OTHER001');
    }

    public function test_customer_cannot_book_an_inactive_service(): void
    {
        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();
        $service->update(['is_active' => false]);

        $response = $this->actingAs($customer)
            ->from(route('bookings.create'))
            ->post(route('bookings.store'), [
                'service_ids' => [$service->id],
                'barber_id' => $barber->id,
                'schedule_at' => now()->addDay()->setTime(11, 0)->format('Y-m-d\\TH:i'),
            ]);

        $response->assertSessionHasErrors('service_ids');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_customer_cannot_submit_a_malformed_or_overlong_booking_date(): void
    {
        $customer = $this->customer();
        $barber = $this->barber();
        $service = $this->service();

        $response = $this->actingAs($customer)
            ->from(route('bookings.create'))
            ->post(route('bookings.store'), [
                'service_ids' => [$service->id],
                'barber_id' => $barber->id,
                'schedule_at' => '2027-12-27T11:00:extra-user-controlled-text',
            ]);

        $response->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);
    }
}
