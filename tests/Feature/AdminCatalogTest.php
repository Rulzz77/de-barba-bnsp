<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-catalog@example.test',
            'phone' => '0800',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function customer(): User
    {
        return User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'customer-catalog@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }

    public function test_admin_can_create_and_update_a_service(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'name' => 'Hair Spa',
                'description' => 'Perawatan rambut.',
                'price' => 65000,
                'duration_minutes' => 45,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('name', 'Hair Spa')->firstOrFail();

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'price' => 65000,
            'duration_minutes' => 45,
            'is_active' => 1,
        ]);

        $this->patch(route('admin.services.update', $service), [
            'name' => 'Hair Spa Premium',
            'description' => 'Perawatan rambut premium.',
            'price' => 75000,
            'duration_minutes' => 50,
            'is_active' => '0',
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Hair Spa Premium',
            'price' => 75000,
            'duration_minutes' => 50,
            'is_active' => 0,
        ]);
    }

    public function test_admin_can_create_and_deactivate_a_barber(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.barbers.store'), [
                'name' => 'Raka',
                'phone' => '081234567890',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.barbers.index'));

        $barber = Barber::query()->where('name', 'Raka')->firstOrFail();

        $this->patch(route('admin.barbers.update', $barber), [
            'name' => 'Raka Pratama',
            'phone' => '081234567891',
            'is_active' => '0',
        ])->assertRedirect(route('admin.barbers.index'));

        $this->assertDatabaseHas('barbers', [
            'id' => $barber->id,
            'name' => 'Raka Pratama',
            'is_active' => 0,
        ]);
    }

    public function test_service_name_must_be_unique(): void
    {
        $admin = $this->admin();

        Service::create([
            'name' => 'Haircut',
            'price' => 35000,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'name' => 'Haircut',
                'price' => 40000,
                'duration_minutes' => 35,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('services', 1);
    }

    public function test_admin_can_update_a_service_without_changing_its_name(): void
    {
        $admin = $this->admin();
        $service = Service::create([
            'name' => 'Haircut',
            'price' => 35000,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.services.update', $service), [
                'name' => 'Haircut',
                'price' => 40000,
                'duration_minutes' => 35,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Haircut',
            'price' => 40000,
        ]);
    }

    public function test_service_with_booking_history_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $service = Service::create([
            'name' => 'Basic Cut',
            'price' => 40000,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-HISTORY01',
            'schedule_at' => now()->addDay()->setTime(11, 0),
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'completed',
        ]);
        $booking->services()->attach($service->id, [
            'price' => 40000,
            'duration_minutes' => 30,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('services', ['id' => $service->id]);
        $this->assertDatabaseHas('booking_details', [
            'booking_id' => $booking->id,
            'service_id' => $service->id,
        ]);
    }

    public function test_barber_with_booking_history_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);

        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-BARBER001',
            'schedule_at' => now()->addDay()->setTime(11, 0),
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.barbers.destroy', $barber))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('barbers', ['id' => $barber->id]);
    }

    public function test_customer_cannot_open_admin_catalog_pages(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)
            ->get(route('admin.services.index'))
            ->assertForbidden();
    }
}
