<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_always_creates_a_customer_account(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => ' New-Customer@Example.Test ',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            // Field tambahan ini harus diabaikan; pengguna publik tidak boleh memilih role.
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('bookings.index'));

        $user = User::query()->where('email', 'new-customer@example.test')->firstOrFail();

        self::assertSame('customer', $user->role);
        self::assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-login@example.test',
            'phone' => '0800',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin-login@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_accepts_email_with_different_letter_case_and_spaces(): void
    {
        $user = User::create([
            'name' => 'Pelanggan',
            'email' => 'member@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $this->post(route('login.store'), [
            'email' => ' MEMBER@EXAMPLE.TEST ',
            'password' => 'password123',
        ])->assertRedirect(route('bookings.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_array_email_input_without_throwing(): void
    {
        $this->post(route('login.store'), [
            'email' => ['unexpected'],
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->post(route('login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
