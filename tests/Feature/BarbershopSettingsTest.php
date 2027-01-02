<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\BarbershopSetting;
use App\Models\Booking;
use App\Models\ShopClosure;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarbershopSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->startOfDay());
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin-settings@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function booking(string $dateTime = '2027-01-03 10:00:00'): Booking
    {
        $customer = User::create([
            'name' => 'Pelanggan',
            'email' => 'customer-settings@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);
        $barber = Barber::create(['name' => 'Raka', 'is_active' => true]);

        return Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-SETTING01',
            'schedule_at' => $dateTime,
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_update_opening_hours_and_weekly_closures(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), [
                'open_time' => '08:00',
                'close_time' => '20:00',
                'closed_days' => [0, 1],
            ])
            ->assertRedirect(route('admin.settings.index'));

        $settings = BarbershopSetting::current();
        $this->assertSame('08:00', $settings->openingTime());
        $this->assertSame('20:00', $settings->closingTime());
        $this->assertSame([0, 1], $settings->closed_days);
    }

    public function test_admin_cannot_reduce_opening_hours_below_an_existing_booking(): void
    {
        $this->booking();

        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), [
                'open_time' => '09:00',
                'close_time' => '10:35',
                'closed_days' => [],
            ])
            ->assertSessionHasErrors('open_time');

        $this->assertSame('21:00', BarbershopSetting::current()->closingTime());
    }

    public function test_admin_can_add_a_special_closure_when_no_active_booking_exists(): void
    {
        $date = now()->addDays(5)->toDateString();

        $this->actingAs($this->admin())
            ->post(route('admin.settings.closures.store'), [
                'closed_date' => $date,
                'reason' => 'Libur khusus',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertTrue(
            ShopClosure::query()->whereDate('closed_date', $date)->where('reason', 'Libur khusus')->exists(),
        );
    }

    public function test_admin_cannot_add_a_special_closure_with_an_active_booking(): void
    {
        $date = now()->addDays(1);
        $this->booking($date->copy()->setTime(10, 0)->toDateTimeString());

        $this->actingAs($this->admin())
            ->post(route('admin.settings.closures.store'), [
                'closed_date' => $date->toDateString(),
                'reason' => 'Libur khusus',
            ])
            ->assertSessionHasErrors('closed_date');

        $this->assertDatabaseCount('shop_closures', 0);
        $this->assertDatabaseCount('bookings', 1);
    }
}
