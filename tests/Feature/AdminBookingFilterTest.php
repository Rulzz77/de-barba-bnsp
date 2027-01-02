<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingFilterTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $name, string $email, string $role): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'phone' => '0812',
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    public function test_admin_can_filter_bookings_by_customer_search_status_and_date_range(): void
    {
        $admin = $this->user('Admin', 'admin-filter@example.test', 'admin');
        $ayu = $this->user('Ayu Putri', 'ayu@example.test', 'customer');
        $bima = $this->user('Bima', 'bima@example.test', 'customer');
        $raka = Barber::create(['name' => 'Raka', 'is_active' => true]);
        $dika = Barber::create(['name' => 'Dika', 'is_active' => true]);

        Booking::create([
            'user_id' => $ayu->id,
            'barber_id' => $raka->id,
            'booking_code' => 'DB-AYU00001',
            'schedule_at' => '2027-01-03 10:00:00',
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'pending',
        ]);
        Booking::create([
            'user_id' => $bima->id,
            'barber_id' => $dika->id,
            'booking_code' => 'DB-BIMA0001',
            'schedule_at' => '2027-01-04 10:00:00',
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', [
                'q' => 'Ayu',
                'status' => 'pending',
                'date_from' => '2027-01-03',
                'date_to' => '2027-01-03',
                'sort' => 'asc',
            ]))
            ->assertOk()
            ->assertSee('DB-AYU00001')
            ->assertDontSee('DB-BIMA0001');
    }

    public function test_admin_can_search_using_booking_code_or_barber_name(): void
    {
        $admin = $this->user('Admin', 'admin-filter2@example.test', 'admin');
        $customer = $this->user('Nadia', 'nadia@example.test', 'customer');
        $barber = Barber::create(['name' => 'Rizky', 'is_active' => true]);
        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-RIZKY001',
            'schedule_at' => now()->addDay(),
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', ['q' => 'Rizky']))
            ->assertOk()
            ->assertSee('DB-RIZKY001');
    }
}
