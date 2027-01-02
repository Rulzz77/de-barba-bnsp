<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\BarberSchedule;
use App\Models\BarbershopSetting;
use App\Models\BarberTimeOff;
use App\Models\Booking;
use App\Models\Service;
use App\Models\ShopClosure;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarberSchedulingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->startOfDay());
    }

    private function user(string $role = 'customer'): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin Uji' : 'Pelanggan Uji',
            'email' => $role.'-schedule@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => $role,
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

    private function requestBooking(User $customer, Barber $barber, Service $service, $start)
    {
        return $this->actingAs($customer)->post(route('bookings.store'), [
            'service_ids' => [$service->id],
            'barber_id' => $barber->id,
            'schedule_at' => $start->format('Y-m-d\\TH:i'),
        ]);
    }

    public function test_booking_is_rejected_during_a_barbers_break_or_day_off(): void
    {
        $customer = $this->user();
        $barber = $this->barber();
        $service = $this->service();
        $start = now()->addDay()->setTime(10, 40);

        BarberSchedule::create([
            'barber_id' => $barber->id,
            'day_of_week' => $start->dayOfWeek,
            'start_time' => '09:00',
            'end_time' => '17:00',
            'break_start' => '10:30',
            'break_end' => '11:00',
            'is_day_off' => false,
        ]);

        $this->requestBooking($customer, $barber, $service, $start)
            ->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);

        BarberSchedule::query()->where('barber_id', $barber->id)
            ->where('day_of_week', $start->dayOfWeek)
            ->update(['is_day_off' => true]);

        $this->requestBooking($customer, $barber, $service, $start->copy()->setTime(12, 0))
            ->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_is_rejected_during_a_barbers_one_off_time_off(): void
    {
        $customer = $this->user();
        $barber = $this->barber();
        $service = $this->service();
        $start = now()->addDay()->setTime(10, 45);

        BarberTimeOff::create([
            'barber_id' => $barber->id,
            'off_date' => $start->toDateString(),
            'start_time' => '10:30',
            'end_time' => '11:30',
            'reason' => 'Izin',
        ]);

        $this->requestBooking($customer, $barber, $service, $start)
            ->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_is_rejected_on_shop_weekly_closure_or_special_closure(): void
    {
        $customer = $this->user();
        $barber = $this->barber();
        $service = $this->service();
        $start = now()->addDay()->setTime(11, 0);
        $settings = BarbershopSetting::current();
        $settings->update(['closed_days' => [$start->dayOfWeek]]);

        $this->requestBooking($customer, $barber, $service, $start)
            ->assertSessionHasErrors('schedule_at');

        $settings->update(['closed_days' => []]);
        ShopClosure::create(['closed_date' => $start->toDateString(), 'reason' => 'Libur khusus']);

        $this->requestBooking($customer, $barber, $service, $start)
            ->assertSessionHasErrors('schedule_at');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_admin_can_save_a_weekly_shift_and_a_time_off_record(): void
    {
        $admin = $this->user('admin');
        $barber = $this->barber();
        $date = now()->addDays(3);

        $this->actingAs($admin)->put(route('admin.shifts.schedule.update', $barber), [
            'day_of_week' => $date->dayOfWeek,
            'is_day_off' => '0',
            'start_time' => '09:00',
            'end_time' => '17:00',
            'break_start' => '12:00',
            'break_end' => '13:00',
        ])->assertRedirect(route('admin.shifts.index'));

        $schedule = BarberSchedule::query()
            ->where('barber_id', $barber->id)
            ->where('day_of_week', $date->dayOfWeek)
            ->firstOrFail();

        $this->assertSame('09:00', substr($schedule->start_time, 0, 5));
        $this->assertSame('17:00', substr($schedule->end_time, 0, 5));
        $this->assertFalse($schedule->is_day_off);

        $this->post(route('admin.time-offs.store'), [
            'barber_id' => $barber->id,
            'off_date' => $date->toDateString(),
            'start_time' => '',
            'end_time' => '',
            'reason' => 'Cuti pribadi',
        ])->assertRedirect(route('admin.shifts.index'));

        $this->assertTrue(
            BarberTimeOff::query()
                ->where('barber_id', $barber->id)
                ->whereDate('off_date', $date->toDateString())
                ->where('reason', 'Cuti pribadi')
                ->exists(),
        );
    }

    public function test_admin_cannot_add_a_shift_day_off_or_time_off_that_conflicts_with_an_active_booking(): void
    {
        $admin = $this->user('admin');
        $customer = $this->user();
        $barber = $this->barber();
        $start = now()->addDay()->setTime(11, 0);

        Booking::create([
            'user_id' => $customer->id,
            'barber_id' => $barber->id,
            'booking_code' => 'DB-SHIFT001',
            'schedule_at' => $start,
            'total_price' => 40000,
            'duration_minutes' => 30,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)->put(route('admin.shifts.schedule.update', $barber), [
            'day_of_week' => $start->dayOfWeek,
            'is_day_off' => '1',
        ])->assertSessionHasErrors('schedule');

        $this->post(route('admin.time-offs.store'), [
            'barber_id' => $barber->id,
            'off_date' => $start->toDateString(),
            'start_time' => '',
            'end_time' => '',
            'reason' => 'Cuti',
        ])->assertSessionHasErrors('time_off');

        $this->assertDatabaseCount('barber_schedules', 0);
        $this->assertDatabaseCount('barber_time_offs', 0);
        $this->assertDatabaseCount('bookings', 1);
    }
}
